<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\LibraryMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryMemberBorrowingTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrow_request_is_saved_against_a_library_member_and_legacy_user(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['quantity' => 3]);

        $this->actingAs($user)
            ->post(route('borrow_books', $book->id))
            ->assertRedirect();

        $member = LibraryMember::where('user_id', $user->id)->firstOrFail();
        $borrow = Borrow::firstOrFail();

        $this->assertSame($user->id, $member->user_id);
        $this->assertSame($user->id, $borrow->user_id);
        $this->assertSame($member->id, $borrow->member_id);
        $this->assertSame('Applied', $borrow->status);
    }

    public function test_borrow_factory_creates_a_member_link_for_legacy_test_data(): void
    {
        $user = User::factory()->create();

        $borrow = Borrow::factory()->create(['user_id' => $user->id]);

        $this->assertNotNull($borrow->member_id);
        $this->assertSame($user->id, $borrow->member->user_id);
    }

    public function test_borrow_mutation_is_not_available_through_get(): void
    {
        $book = Book::factory()->create();

        $this->get('/borrow_books/'.$book->id)->assertStatus(405);
        $this->assertDatabaseCount('borrows', 0);
    }

    public function test_borrow_uses_an_existing_school_member_linked_to_the_login(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $member = LibraryMember::create([
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_system' => 'school-information',
            'user_id' => $user->id,
            'member_code' => 'SCHOOL-0001',
            'member_type' => 'student',
            'name' => 'School Name',
        ]);

        $this->actingAs($user)
            ->post(route('borrow_books', $book->id))
            ->assertRedirect();

        $this->assertSame(1, LibraryMember::count());
        $this->assertSame($member->id, Borrow::firstOrFail()->member_id);
    }

    public function test_inactive_school_member_cannot_create_a_borrow_request(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        LibraryMember::create([
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_system' => 'school-information',
            'user_id' => $user->id,
            'member_code' => 'SCHOOL-0001',
            'member_type' => 'student',
            'name' => 'Inactive Member',
            'source_status' => 'inactive',
        ]);

        $this->actingAs($user)
            ->post(route('borrow_books', $book->id))
            ->assertRedirect()
            ->assertSessionHas('message', __('Your library membership is not active.'));

        $this->assertDatabaseCount('borrows', 0);
    }

    public function test_member_cannot_cancel_another_members_request(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $book = Book::factory()->create();
        $member = LibraryMember::create([
            'user_id' => $owner->id,
            'member_code' => 'LOCAL-'.$owner->id,
            'member_type' => 'local',
            'name' => $owner->name,
        ]);
        $borrow = Borrow::create([
            'book_id' => $book->id,
            'user_id' => $owner->id,
            'member_id' => $member->id,
            'status' => 'Applied',
        ]);

        $this->actingAs($otherUser)
            ->delete(route('cancel_req', $borrow->id))
            ->assertForbidden();

        $this->assertDatabaseHas('borrows', ['id' => $borrow->id]);
    }

    public function test_admin_approval_and_return_update_stock_only_once(): void
    {
        $admin = User::factory()->create(['usertype' => 'admin']);
        $borrower = User::factory()->create();
        $book = Book::factory()->create(['quantity' => 1]);
        $member = LibraryMember::create([
            'user_id' => $borrower->id,
            'member_code' => 'LOCAL-'.$borrower->id,
            'member_type' => 'local',
            'name' => $borrower->name,
        ]);
        $borrow = Borrow::create([
            'book_id' => $book->id,
            'user_id' => $borrower->id,
            'member_id' => $member->id,
            'status' => 'Applied',
        ]);

        $this->actingAs($admin)
            ->post(route('approved_book', $borrow->id))
            ->assertRedirect();
        $this->post(route('approved_book', $borrow->id))->assertRedirect();

        $this->assertSame(0, (int) $book->fresh()->quantity);
        $this->assertSame('Approved', $borrow->fresh()->status);

        $this->post(route('returned_book', $borrow->id))->assertRedirect();
        $this->post(route('returned_book', $borrow->id))->assertRedirect();

        $this->assertSame(1, (int) $book->fresh()->quantity);
        $this->assertSame('Returned', $borrow->fresh()->status);
    }

    public function test_deleting_a_login_account_preserves_member_and_borrow_history(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $member = LibraryMember::create([
            'user_id' => $user->id,
            'member_code' => 'LOCAL-'.$user->id,
            'member_type' => 'local',
            'name' => $user->name,
        ]);
        $borrow = Borrow::create([
            'book_id' => $book->id,
            'user_id' => $user->id,
            'member_id' => $member->id,
            'status' => 'Returned',
        ]);

        $user->delete();

        $this->assertDatabaseHas('library_members', [
            'id' => $member->id,
            'user_id' => null,
        ]);
        $this->assertDatabaseHas('borrows', [
            'id' => $borrow->id,
            'user_id' => null,
            'member_id' => $member->id,
        ]);
    }

    public function test_admin_can_link_a_school_member_to_a_login_account(): void
    {
        $admin = User::factory()->create(['usertype' => 'admin']);
        $user = User::factory()->create();
        $member = LibraryMember::create([
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_system' => 'school-information',
            'member_code' => 'SCHOOL-0001',
            'member_type' => 'student',
            'name' => 'School Name',
        ]);

        $this->actingAs($admin)
            ->post(route('update_user', $user->id), [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'usertype' => 'user',
                'member_id' => $member->id,
            ])
            ->assertRedirect('/show_user');

        $this->assertSame($user->id, $member->fresh()->user_id);
    }
}
