<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class BooksImport implements SkipsOnFailure, ToCollection, WithHeadingRow, WithValidation
{
    use SkipsFailures;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $category = Category::where('cat_title', $row['category'])->first();

            if (! $category) {
                continue;
            }

            $book = new Book;
            $book->title = $row['title'] ?? null;
            $book->auther_name = $row['author_name'] ?? null;
            $book->price = $row['price'] ?? null;
            $book->quantity = $row['quantity'] ?? 0;
            $book->description = $row['description'] ?? null;
            $book->category_id = $category->id;
            $book->book_code = 'BK-'.strtoupper(uniqid());
            $book->save();
        }
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|exists:categories,cat_title',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'title.required' => 'The title field is required.',
            'author_name.required' => 'The author name field is required.',
            'price.required' => 'The price field is required.',
            'price.numeric' => 'The price must be a number.',
            'price.min' => 'The price must be at least 0.',
            'quantity.required' => 'The quantity field is required.',
            'quantity.integer' => 'The quantity must be an integer.',
            'quantity.min' => 'The quantity must be at least 1.',
            'category.required' => 'The category field is required.',
            'category.exists' => 'The selected category does not exist.',
        ];
    }
}
