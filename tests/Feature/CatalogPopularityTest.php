<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogPopularityTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_popular_count_includes_approved_and_returned_borrows_only(): void
    {
        $borrower = User::factory()->create();
        $popularBook = Book::factory()->create(['title' => 'Popular Book']);
        $rejectedBook = Book::factory()->create(['title' => 'Rejected Book']);
        Book::factory()->create(['title' => 'Unborrowed Book']);

        foreach (['Approved', 'Approved', 'Returned'] as $status) {
            Borrow::factory()->create([
                'book_id' => $popularBook->id,
                'user_id' => $borrower->id,
                'status' => $status,
            ]);
        }

        foreach (['Rejected', 'Pending', 'Applied'] as $status) {
            Borrow::factory()->create([
                'book_id' => $rejectedBook->id,
                'user_id' => $borrower->id,
                'status' => $status,
            ]);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('data-popular-count="3"', false)
            ->assertSee('data-popular-count="0"', false)
            ->assertSee('value="popular"', false)
            ->assertSee('Paling banyak dipinjam');
    }

    public function test_indonesian_catalog_sort_labels_are_translated(): void
    {
        app()->setLocale('id');

        $translations = [
            'Sort by' => 'Urutkan berdasarkan',
            'Sort books' => 'Urutkan buku',
            'Default order' => 'Urutan awal',
            'Most borrowed' => 'Paling banyak dipinjam',
            'Title A-Z' => 'Judul A-Z',
            'Title Z-A' => 'Judul Z-A',
            'Author A-Z' => 'Penulis A-Z',
            'Available quantity (high to low)' => 'Stok tersedia (terbanyak)',
        ];

        foreach ($translations as $source => $translation) {
            $this->assertSame($translation, __($source));
        }
    }
}
