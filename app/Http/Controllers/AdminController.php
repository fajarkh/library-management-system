<?php

namespace App\Http\Controllers;

use App\Imports\BooksImport;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\Guru;
use App\Models\LibraryMember;
use App\Models\User;
use App\Traits\HandlesTableQueries;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    use HandlesTableQueries;

    public function index()
    {
        if (Auth::id()) {
            $user_type = Auth()->user()->usertype;

            if ($user_type == 'admin') {
                $user = User::all()->count();
                $book = Book::all()->count();
                $borrow = Borrow::where('status', 'Approved')->count();
                $returned = Borrow::where('status', 'Returned')->count();

                $title = __('admin.dashboard');

                return view('admin.index', compact('user', 'book', 'borrow', 'returned', 'title'));
            } elseif ($user_type == 'user') {
                $data = Book::all();

                $category = Category::all();

                $title = __('general.home');

                return view('home.index', compact('data', 'category', 'title'));
            } else {
                return redirect()->back();
            }
        }
    }

    public function category_page(Request $request): View
    {
        $data = $this->paginateTable(
            $request,
            Category::query()->orderByDesc('id'),
            ['cat_title'],
            ['category' => 'cat_title']
        );

        $title = __('admin.category_list');

        return view('admin.category', compact('data', 'title'));
    }

    public function add_category(Request $request)
    {
        $data = new Category;

        $data->cat_title = $request->category;

        $data->save();

        return redirect()->back()->with('message', __('admin.category_added_successfully'));
    }

    public function cat_delete($id)
    {
        $data = Category::find($id);

        $data->delete();

        return redirect()->back()->with('message', __('admin.category_deleted_successfully'));
    }

    public function edit_category($id)
    {
        $data = Category::find($id);

        $title = __('admin.update_category');

        return view('admin.edit_category', compact('data', 'title'));
    }

    public function update_category(Request $request, $id)
    {
        $data = Category::find($id);

        $data->cat_title = $request->cat_name;

        $data->save();

        return redirect('/category_page')->with('message', __('admin.category_updated_successfully'));
    }

    public function add_book()
    {
        $data = Category::all();

        $title = __('admin.add_new_book');

        return view('admin.add_book', compact('data', 'title'));
    }

    public function store_book(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'auther_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|exists:categories,id',
            'book_img' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'auther_img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = new Book;
        $data->title = $validatedData['title'];
        $data->auther_name = $validatedData['auther_name'];
        $data->price = $validatedData['price'];
        $data->quantity = $validatedData['quantity'];
        $data->description = $validatedData['description'] ?? null;
        $data->category_id = $validatedData['category'];
        $data->book_code = 'BK-'.strtoupper(uniqid());

        if ($request->hasFile('book_img')) {
            $book_image = $request->file('book_img');
            $book_image_name = time().'_'.$book_image->getClientOriginalName();
            $book_image->move(public_path('book'), $book_image_name);
            $data->book_img = $book_image_name;
        }

        if ($request->hasFile('auther_img')) {
            $auther_image = $request->file('auther_img');
            $auther_image_name = time().'_'.$auther_image->getClientOriginalName();
            $auther_image->move(public_path('auther'), $auther_image_name);
            $data->auther_img = $auther_image_name;
        }

        $data->save();

        return redirect()->back()->with('message', __('admin.book_added_successfully'));
    }

    public function show_book(Request $request): View
    {
        $book = $this->paginateTable(
            $request,
            Book::query()->with('category')->orderByDesc('id'),
            ['title', 'auther_name', 'price', 'quantity', 'description', 'book_code', 'category.cat_title'],
            [
                'title' => 'title',
                'author' => 'auther_name',
                'price' => 'price',
                'quantity' => 'quantity',
                'description' => 'description',
                'category' => 'category.cat_title',
                'code' => 'book_code',
            ]
        );

        $writer = new PngWriter;

        foreach ($book as $b) {
            $bookUrl = url('book_details/'.$b->id);

            $qr = QrCode::create($bookUrl)->setSize(120)->setMargin(5);
            $result = $writer->write($qr);
            $b->qr_base64 = base64_encode($result->getString());
        }

        $title = __('admin.all_books');

        return view('admin.show_book', compact('book', 'title'));
    }

    public function book_delete($id)
    {
        $data = Book::find($id);

        $data->delete();

        return redirect()->back()->with('message', __('admin.book_deleted_successfully'));
    }

    public function edit_book($id)
    {
        $data = Book::find($id);

        $category = Category::all();

        $title = __('admin.update_book');

        return view('admin.edit_book', compact('data', 'category', 'title'));
    }

    public function update_book(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'auther_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|exists:categories,id',
            'book_img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'auther_img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = Book::findOrFail($id);

        $data->title = $validatedData['title'];
        $data->auther_name = $validatedData['auther_name'];
        $data->price = $validatedData['price'];
        $data->quantity = $validatedData['quantity'];
        $data->description = $validatedData['description'] ?? null;
        $data->category_id = $validatedData['category'];

        if ($request->hasFile('book_img')) {
            if ($data->book_img && file_exists(public_path('book/'.$data->book_img))) {
                unlink(public_path('book/'.$data->book_img));
            }

            $book_image = $request->file('book_img');
            $book_image_name = time().'_'.$book_image->getClientOriginalName();
            $book_image->move(public_path('book'), $book_image_name);
            $data->book_img = $book_image_name;
        }

        if ($request->hasFile('auther_img')) {
            if ($data->auther_img && file_exists(public_path('auther/'.$data->auther_img))) {
                unlink(public_path('auther/'.$data->auther_img));
            }

            $auther_image = $request->file('auther_img');
            $auther_image_name = time().'_'.$auther_image->getClientOriginalName();
            $auther_image->move(public_path('auther'), $auther_image_name);
            $data->auther_img = $auther_image_name;
        }

        $data->save();

        return redirect('/show_book')->with('message', __('admin.book_updated_successfully'));
    }

    public function borrow_request(Request $request): View
    {
        $data = $this->paginateTable(
            $request,
            Borrow::query()->with(['book', 'member.user', 'user'])->orderByDesc('id'),
            [
                'member.name',
                'user.name',
                'member.user.email',
                'user.email',
                'member.user.phone',
                'user.phone',
                'book.title',
                'book.quantity',
                'status',
            ],
            [
                'name' => ['member.name', 'user.name'],
                'email' => ['member.user.email', 'user.email'],
                'phone' => ['member.user.phone', 'user.phone'],
                'book_title' => 'book.title',
                'quantity' => 'book.quantity',
                'status' => 'status',
            ]
        );

        $title = __('admin.borrow_requests');

        return view('admin.borrow_request', compact('data', 'title'));
    }

    public function approved_book($id)
    {
        DB::transaction(function () use ($id): void {
            $borrow = Borrow::query()->lockForUpdate()->findOrFail($id);

            if ($borrow->status === 'Approved') {
                return;
            }

            abort_unless(in_array($borrow->status, ['Applied', 'Pending'], true), 422);

            $book = Book::query()->lockForUpdate()->findOrFail($borrow->book_id);
            abort_unless((int) $book->quantity > 0, 422, 'Book is out of stock.');

            $book->quantity = (int) $book->quantity - 1;
            $book->save();

            $borrow->status = 'Approved';
            $borrow->save();
        });

        return redirect()->back();
    }

    public function returned_book($id)
    {
        DB::transaction(function () use ($id): void {
            $borrow = Borrow::query()->lockForUpdate()->findOrFail($id);

            if ($borrow->status === 'Returned') {
                return;
            }

            abort_unless($borrow->status === 'Approved', 422);

            $book = Book::query()->lockForUpdate()->findOrFail($borrow->book_id);
            $book->quantity = (int) $book->quantity + 1;
            $book->save();

            $borrow->status = 'Returned';
            $borrow->save();
        });

        return redirect()->back();
    }

    public function rejected_book($id)
    {
        DB::transaction(function () use ($id): void {
            $data = Borrow::query()->lockForUpdate()->findOrFail($id);

            if ($data->status === 'Rejected') {
                return;
            }

            abort_unless(in_array($data->status, ['Applied', 'Pending'], true), 422);

            $data->status = 'Rejected';
            $data->save();
        });

        return redirect()->back();
    }

    public function add_user()
    {
        $title = __('admin.add_new_user');

        return view('admin.add_user', compact('title'));
    }

    public function store_user(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'usertype' => 'required|string',
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->usertype = $request->usertype;
        $user->save();

        return redirect()->back()->with('message', __('admin.user_added_successfully'));
    }

    public function show_user(Request $request): View
    {
        $data = $this->paginateTable(
            $request,
            User::query()->orderByDesc('id'),
            ['name', 'email', 'phone', 'address', 'usertype'],
            [
                'name' => 'name',
                'email' => 'email',
                'phone' => 'phone',
                'address' => 'address',
                'type' => 'usertype',
            ]
        );

        $title = __('admin.all_users');

        return view('admin.show_user', compact('data', 'title'));
    }

    public function delete_user($id)
    {
        $data = User::find($id);
        $data->delete();

        return redirect()->back()->with('message', __('admin.user_deleted_successfully'));
    }

    public function edit_user($id)
    {
        $data = User::with('libraryMember')->findOrFail($id);
        $members = LibraryMember::query()
            ->whereNull('user_id')
            ->orWhere('user_id', $data->id)
            ->orderBy('name')
            ->get();

        $title = __('admin.edit_user');

        return view('admin.edit_user', compact('data', 'members', 'title'));
    }

    public function update_user(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'usertype' => 'required|in:user,admin,staff',
            'member_id' => [
                'nullable',
                'integer',
                Rule::exists('library_members', 'id')->where(function ($query) use ($id): void {
                    $query->whereNull('user_id')->orWhere('user_id', $id);
                }),
            ],
        ]);

        DB::transaction(function () use ($request, $user): void {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->usertype = $request->usertype;
            $user->save();

            LibraryMember::query()->where('user_id', $user->id)->update(['user_id' => null]);

            if ($request->filled('member_id')) {
                $member = LibraryMember::query()
                    ->whereKey($request->integer('member_id'))
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless($member->user_id === null, 422, 'The library member is already linked to another account.');

                $member->user_id = $user->id;
                $member->save();
            }
        });

        return redirect('/show_user')->with('message', __('admin.user_updated_successfully'));
    }

    public function guru_page(Request $request): View
    {
        $data = $this->paginateTable(
            $request,
            Guru::query()->orderBy('nama_lengkap'),
            ['nama_lengkap', 'nip', 'nuptk', 'nik', 'jenis_ptk_id_str', 'jabatan_ptk_id_str', 'status_kepegawaian_id_str', 'no_hp', 'email'],
            [
                'name' => 'nama_lengkap',
                'nip' => 'nip',
                'nuptk' => 'nuptk',
                'nik' => 'nik',
                'jenis_ptk' => 'jenis_ptk_id_str',
                'jabatan' => 'jabatan_ptk_id_str',
                'status_kepegawaian' => 'status_kepegawaian_id_str',
                'phone' => 'no_hp',
                'email' => 'email',
            ]
        );

        $title = __('admin.all_guru');

        return view('admin.show_guru', compact('data', 'title'));
    }

    public function add_guru()
    {
        $title = __('admin.add_new_guru');

        return view('admin.add_guru', compact('title'));
    }

    public function store_guru(Request $request)
    {
        $validatedData = $request->validate($this->guruValidationRules());

        Guru::create($this->guruPayload($validatedData));

        return redirect()->back()->with('message', __('admin.guru_added_successfully'));
    }

    public function edit_guru($id)
    {
        $data = Guru::findOrFail($id);

        $title = __('admin.edit_guru');

        return view('admin.edit_guru', compact('data', 'title'));
    }

    public function update_guru(Request $request, $id)
    {
        $validatedData = $request->validate($this->guruValidationRules());

        $data = Guru::findOrFail($id);
        $data->update($this->guruPayload($validatedData));

        return redirect('/guru_page')->with('message', __('admin.guru_updated_successfully'));
    }

    public function guru_delete($id)
    {
        $data = Guru::findOrFail($id);

        $data->delete();

        return redirect()->back()->with('message', __('admin.guru_deleted_successfully'));
    }

    /**
     * @return array<string, string>
     */
    private function guruValidationRules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'agama_id_str' => 'nullable|string|max:255',
            'nik' => 'nullable|string|max:50',
            'nuptk' => 'nullable|string|max:50',
            'nip' => 'nullable|string|max:50',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string|max:1000',
            'jenis_ptk_id_str' => 'nullable|string|max:255',
            'jabatan_ptk_id_str' => 'nullable|string|max:255',
            'status_kepegawaian_id_str' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'pendidikan_terakhir' => 'nullable|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'bidang_studi_terakhir' => 'nullable|string|max:255',
            'pangkat_golongan_terakhir' => 'nullable|string|max:255',
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Mirror the Dapodik import: keep the denormalised display columns aligned
     * with their *_str counterparts when editing teachers manually.
     *
     * @param  array<string, mixed>  $validatedData
     * @return array<string, mixed>
     */
    private function guruPayload(array $validatedData): array
    {
        $validatedData['status_aktif'] = (bool) ($validatedData['status_aktif'] ?? false);
        $validatedData['jenis_ptk'] = $validatedData['jenis_ptk_id_str'] ?? null;
        $validatedData['agama'] = $validatedData['agama_id_str'] ?? null;
        $validatedData['status_kepegawaian'] = $validatedData['status_kepegawaian_id_str'] ?? null;

        return $validatedData;
    }

    public function downloadQr($id)
    {
        $book = Book::findOrFail($id);
        $bookUrl = url('book_details/'.$book->id);
        $qr = QrCode::create($bookUrl)->setSize(200);
        $writer = new PngWriter;
        $result = $writer->write($qr);

        return new Response(
            $result->getString(),
            200,
            [
                'Content-Type' => 'image/png',
                'Content-Disposition' => 'attachment; filename="QR-'.$book->book_code.'.png"',
            ]
        );
    }

    public function generateAllQrPdf()
    {
        $books = Book::all();
        $writer = new PngWriter;
        $qrData = [];

        foreach ($books as $book) {
            $bookUrl = url('book_details/'.$book->id);
            $qr = QrCode::create($bookUrl)->setSize(150)->setMargin(5);
            $result = $writer->write($qr);
            $qrBase64 = base64_encode($result->getString());

            $qrData[] = [
                'title' => $book->title,
                'code' => $book->book_code,
                'qr_base64' => $qrBase64,
            ];
        }

        $pdf = Pdf::loadView('admin.all_qr_pdf', compact('qrData'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('All_Book_QR.pdf');
    }

    public function downloadBookTemplate(): BinaryFileResponse
    {
        $categories = Category::pluck('cat_title')->toArray();
        if (empty($categories)) {
            $categories = ['Fiction', 'Non-Fiction', 'Science', 'History', 'Biography'];
        }

        return Excel::download(new class($categories) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\ShouldAutoSize, \Maatwebsite\Excel\Concerns\WithEvents, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping
        {
            private $categories;

            public function __construct(array $categories)
            {
                $this->categories = $categories;
            }

            public function collection()
            {
                return collect([
                    [
                        'title' => 'Sample Book Title',
                        'author_name' => 'Author Name',
                        'price' => 150000,
                        'quantity' => 10,
                        'description' => 'Book description here',
                        'category' => $this->categories[0] ?? 'Fiction',
                    ],
                ]);
            }

            public function headings(): array
            {
                return [
                    'title',
                    'author_name',
                    'price',
                    'quantity',
                    'description',
                    'category',
                ];
            }

            public function map($row): array
            {
                return [
                    $row['title'],
                    $row['author_name'],
                    $row['price'],
                    $row['quantity'],
                    $row['description'],
                    $row['category'],
                ];
            }

            public function registerEvents(): array
            {
                return [
                    \Maatwebsite\Excel\Events\AfterSheet::class => function (\Maatwebsite\Excel\Events\AfterSheet $event) {
                        $sheet = $event->sheet->getDelegate();
                        $this->setDropdown($sheet, 'F', 2, 1000, $this->categories);
                    },
                ];
            }

            private function setDropdown($sheet, string $column, int $startRow, int $endRow, array $options): void
            {
                $formula = '"'.implode(',', $options).'"';
                $validation = $sheet->getCell("{$column}{$startRow}")->getDataValidation();
                $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
                $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
                $validation->setAllowBlank(true);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setShowDropDown(true);
                $validation->setErrorTitle('Input Tidak Valid');
                $validation->setError('Silakan pilih nilai yang tersedia pada daftar dropdown.');
                $validation->setFormula1($formula);

                for ($row = $startRow + 1; $row <= $endRow; $row++) {
                    $sheet->getCell("{$column}{$row}")->setDataValidation(clone $validation);
                }
            }
        }, 'book_import_template.xlsx');
    }

    public function importBooks(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $import = new BooksImport;
        Excel::import($import, $request->file('file'));

        $failures = $import->failures();

        if ($failures->isNotEmpty()) {
            $messages = $failures->map(function ($failure) {
                return 'Row '.$failure->row().': '.implode(', ', $failure->errors());
            })->implode("\n");

            return redirect()->back()->with('error', 'Import completed with errors:\n'.$messages);
        }

        return redirect()->back()->with('message', __('admin.books_imported_successfully'));
    }
}
