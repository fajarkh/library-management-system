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

    public function test_home_book_markup_exposes_alpine_filter_and_sort_data(): void
    {
        $createdAt = now()->startOfSecond();
        $book = new Book;
        $book->forceFill([
            'id' => 1,
            'title' => 'Sample Book',
            'auther_name' => 'Sample Author',
            'quantity' => 3,
            'created_at' => $createdAt,
        ]);

        $html = view('home.book', ['data' => collect([$book])])->render();

        $this->assertStringContainsString('x-data="catalogGrid"', $html);
        $this->assertStringContainsString('data-created-at="'.$createdAt->getTimestamp().'"', $html);
        $this->assertStringContainsString('value="title-asc"', $html);
        $this->assertStringContainsString('value="quantity-desc"', $html);
        $this->assertStringContainsString('x-show="matchesFilter($el)"', $html);
    }

    public function test_home_page_loads_catalog_component_before_livewire_alpine(): void
    {
        $this->withoutVite();

        $catalogPages = [
            view('home.index', [
                'data' => collect(),
                'category' => collect(),
                'title' => 'Home',
            ])->render(),
            view('home.explore', [
                'data' => collect(),
                'category' => collect(),
                'title' => 'Explore Books',
            ])->render(),
        ];

        foreach ($catalogPages as $html) {
            $versionedScriptPath = 'assets/js/custom.js?v='.filemtime(public_path('assets/js/custom.js'));
            $catalogScriptPosition = strpos($html, $versionedScriptPath);
            $livewireScriptPosition = strpos($html, '/livewire/livewire.js');

            $this->assertNotFalse($catalogScriptPosition);
            $this->assertNotFalse($livewireScriptPosition);
            $this->assertTrue($catalogScriptPosition < $livewireScriptPosition);
            $this->assertStringContainsString('x-data="catalogGrid"', $html);
            $this->assertStringContainsString('value="title-asc"', $html);
            $this->assertStringNotContainsString('isotope', $html);
        }
    }
}
