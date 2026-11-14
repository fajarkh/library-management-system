<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\LibraryMember;
use App\Models\User;
use App\Traits\HandlesTableQueries;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\RedirectResponse;

class HomeController extends Controller
{
    use HandlesTableQueries;

    public function index()
    {
        $data = Book::query()
            ->withCount([
                'borrows as popular_borrows_count' => fn ($query) => $query->whereIn('status', ['Approved', 'Returned']),
            ])
            ->get();

        $category = Category::all();

        $title = __('Home');

        return view('home.index', compact('data', 'category', 'title'));
    }

    public function borrow_books($id)
    {
        $user = Auth::user();
        abort_unless($user !== null, 401);

        $result = DB::transaction(function () use ($id, $user): string {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            $book = Book::query()->lockForUpdate()->findOrFail($id);

            if ((int) $book->quantity <= 0) {
                return 'out_of_stock';
            }

            $member = $user->libraryMember()->firstOrCreate([], [
                'member_code' => 'LOCAL-'.$user->id,
                'member_type' => 'local',
                'name' => $user->name,
                'membership_status' => 'active',
            ]);

            if ($member->membership_status !== 'active' || $member->source_status === 'inactive') {
                return 'inactive_member';
            }

            $existing = Borrow::query()
                ->where('book_id', $book->id)
                ->where(function ($query) use ($member, $user): void {
                    $query->where('member_id', $member->id)
                        ->orWhere('user_id', $user->id);
                })
                ->whereIn('status', ['Applied', 'Pending', 'Approved'])
                ->exists();

            if ($existing) {
                return 'existing_request';
            }

            $borrow = new Borrow;
            $borrow->book_id = $book->id;
            $borrow->user_id = $user->id;
            $borrow->member_id = $member->id;
            $borrow->status = 'Applied';
            $borrow->save();

            return 'created';
        });

        if ($result === 'out_of_stock') {
            return redirect()->back()->with('message', __('Book is already out of stock.'));
        }

        if ($result === 'inactive_member') {
            return redirect()->back()->with('message', __('Your library membership is not active.'));
        }

        if ($result === 'existing_request') {
            return redirect()->back()->with('message', __('You already have a pending or approved request for this book.'));
        }

        return redirect()->back()->with('message', __('A request is sent to admin to borrow this book.'));
    }

    public function book_history(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = User::query()->with('libraryMember')->findOrFail(Auth::id());
            $member = $user->libraryMember;
            $query = Borrow::query()->with('book')
                ->where(function ($query) use ($user, $member): void {
                    $query->where('user_id', $user->id);

                    if ($member !== null) {
                        $query->orWhere('member_id', $member->id);
                    }
                })
                ->orderByDesc('id');

            $data = $this->paginateTable(
                $request,
                $query,
                ['book.title', 'book.auther_name', 'status'],
                [
                    'book_title' => 'book.title',
                    'author' => 'book.auther_name',
                    'status' => 'status',
                ]
            );

            $title = __('My History');

            return view('home.book_history', compact('data', 'title'));
        } else {
            return redirect()->route('login')->with('message', __('Please login first.'));
        }
    }

    public function cancel_req($id)
    {
        $user = Auth::user();
        abort_unless($user !== null, 401);

        DB::transaction(function () use ($id, $user): void {
            $data = Borrow::query()->lockForUpdate()->findOrFail($id);
            $isOwner = $data->user_id === $user->id
                || ($data->member_id !== null && LibraryMember::query()
                    ->whereKey($data->member_id)
                    ->where('user_id', $user->id)
                    ->exists());

            abort_unless($isOwner, 403);
            abort_unless(in_array($data->status, ['Applied', 'Pending'], true), 403);

            $data->delete();
        });

        return redirect()->back()->with('message', __('Book Borrow request canceled successfully'));
    }

    public function explore()
    {
        $category = Category::all();

        $data = Book::all();

        $title = __('Explore Books');

        return view('home.explore', compact('data', 'category', 'title'));
    }

    public function search(Request $request)
    {
        $category = Category::all();

        $search = $request->search;

        $data = Book::where('title', 'LIKE', '%'.$search.'%')->orWhere('auther_name', 'LIKE', '%'.$search.'%')->get();

        $title = __('Search');

        return view('home.explore', compact('data', 'category', 'title'));
    }

    public function cat_search($id)
    {
        $category = Category::all();

        $data = Book::where('category_id', $id)->get();

        $title = __('Category Search');

        return view('home.explore', compact('data', 'category', 'title'));
    }

    public function book_details($id)
    {
        $data = Book::find($id);

        if (! $data) {
            return redirect()->back()->with('message', __('Book not found.'));
        }

        $bookUrl = url('book_details/'.$data->id);

        $qr = QrCode::create($bookUrl)
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::High)
            ->setSize(200)
            ->setMargin(10)
            ->setRoundBlockSizeMode(RoundBlockSizeMode::Margin);

        $writer = new PngWriter;
        $result = $writer->write($qr);
        $data->qr_base64 = base64_encode($result->getString());

        $title = __('Books Details');

        return view('home.book_details', compact('data', 'title'));
    }
}
