<?php

namespace Tests\Feature;

use App\Models\Book;
use Tests\TestCase;

class BookImageFallbackTest extends TestCase
{
    public function test_missing_book_and_author_images_do_not_generate_urls(): void
    {
        $book = new Book;
        $book->forceFill([
            'book_img' => 'books/default-book.jpg',
            'auther_img' => 'authors/default-author.jpg',
        ]);

        $this->assertNull($book->book_image_url);
        $this->assertNull($book->author_image_url);
    }

    public function test_home_book_markup_omits_missing_image_sources(): void
    {
        $book = new Book;
        $book->forceFill([
            'id' => 1,
            'title' => 'Sample Book',
            'auther_name' => 'Sample Author',
            'quantity' => 1,
            'book_img' => 'books/default-book.jpg',
            'auther_img' => 'authors/default-author.jpg',
        ]);

        $html = view('home.book', ['data' => collect([$book])])->render();

        $this->assertStringNotContainsString('default-book.jpg', $html);
        $this->assertStringNotContainsString('default-author.jpg', $html);
        $this->assertStringContainsString('data-image-fallback="book"', $html);
        $this->assertStringContainsString('data-image-fallback="author"', $html);
    }
}
