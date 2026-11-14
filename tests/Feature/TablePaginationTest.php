<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TablePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_table_paginates_and_preserves_filters_in_links(): void
    {
        $this->actingAs($this->admin());

        foreach (range(1, 26) as $number) {
            Category::create(['cat_title' => 'Category '.$number]);
        }

        $response = $this->get('/category_page?per_page=25&filters[category]=Category');

        $response->assertOk()
            ->assertSee('Category 26')
            ->assertSee('page=2', false)
            ->assertSee('name="per_page"', false);

        $this->get('/category_page?filters[category]=Does not exist')
            ->assertOk()
            ->assertSee(__('No categories found.'));
    }

    public function test_book_table_searches_and_filters_by_related_category(): void
    {
        $this->actingAs($this->admin());

        $fiction = Category::create(['cat_title' => 'Fiction']);
        $history = Category::create(['cat_title' => 'History']);
        $matchingBook = Book::factory()->create([
            'title' => 'Searchable Novel',
            'category_id' => $fiction->id,
        ]);
        Book::factory()->create([
            'title' => 'Searchable Archive',
            'category_id' => $history->id,
        ]);

        $this->get('/show_book?search=Searchable&filters[category]=Fiction')
            ->assertOk()
            ->assertSee($matchingBook->title)
            ->assertDontSee('Searchable Archive');
    }

    public function test_borrow_table_filters_borrower_and_status_columns(): void
    {
        $this->actingAs($this->admin());
        $borrower = User::factory()->create([
            'name' => 'Filtered Borrower',
            'email' => 'filtered@example.test',
            'phone' => '08123456789',
        ]);
        $book = Book::factory()->create(['title' => 'Filtered Book']);
        Borrow::factory()->create([
            'book_id' => $book->id,
            'user_id' => $borrower->id,
            'status' => 'Approved',
        ]);

        $otherBorrower = User::factory()->create(['name' => 'Other Borrower']);
        Borrow::factory()->create([
            'book_id' => $book->id,
            'user_id' => $otherBorrower->id,
            'status' => 'Rejected',
        ]);

        $this->get('/borrow_request?search=Filtered&filters[name]=Filtered&filters[status]=Approved')
            ->assertOk()
            ->assertSee('filtered@example.test')
            ->assertDontSee('Other Borrower');
    }

    public function test_user_table_searches_and_filters_user_type(): void
    {
        $this->actingAs($this->admin());
        $matchingUser = User::factory()->create([
            'name' => 'Needle Reader',
            'email' => 'needle@example.test',
            'usertype' => 'user',
        ]);
        User::factory()->create([
            'name' => 'Needle Admin',
            'email' => 'needle-admin@example.test',
            'usertype' => 'admin',
        ]);

        $this->get('/show_user?search=Needle&filters[type]=user')
            ->assertOk()
            ->assertSee($matchingUser->email)
            ->assertDontSee('needle-admin@example.test');
    }

    public function test_borrow_history_is_paginated_filtered_and_scoped_to_the_current_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $matchingBook = Book::factory()->create(['title' => 'My Searchable Book']);
        $otherBook = Book::factory()->create(['title' => 'Other Searchable Book']);
        Borrow::factory()->create([
            'book_id' => $matchingBook->id,
            'user_id' => $user->id,
            'status' => 'Applied',
        ]);
        Borrow::factory()->create([
            'book_id' => $otherBook->id,
            'user_id' => $otherUser->id,
            'status' => 'Applied',
        ]);

        $this->actingAs($user)
            ->get('/book_history?search=Searchable&filters[book_title]=My')
            ->assertOk()
            ->assertSee($matchingBook->title)
            ->assertDontSee($otherBook->title);
    }

    public function test_table_query_rejects_filter_keys_outside_the_allowlist(): void
    {
        $this->actingAs($this->admin())
            ->from('/category_page')
            ->get('/category_page?filters[unknown]=value')
            ->assertRedirect('/category_page')
            ->assertSessionHasErrors('filters');
    }

    private function admin(): User
    {
        return User::factory()->create(['usertype' => 'admin']);
    }
}
