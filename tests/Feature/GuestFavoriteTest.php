<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\CreatesStoreSchema;
use Tests\TestCase;

class GuestFavoriteTest extends TestCase
{
    use CreatesStoreSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createStoreSchema();
    }

    public function test_guest_favorite_redirects_to_login_and_adds_favorite_after_login(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $book = $this->createBookFor($seller);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('افزودن به علاقه مندی ها')
            ->assertSee(route('favorites.toggle', $book->id), false);

        $this->post(route('favorites.toggle', $book->id))
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'pending_favorites',
                fn (mixed $pending): bool => $pending === [$book->id]
            )
            ->assertSessionHas('url.intended', route('books.show', $book->id));

        $this->post(route('login.store'), [
            'email' => $buyer->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('books.show', $book->id));

        $this->assertAuthenticatedAs($buyer);
        $this->assertDatabaseHas('favorites', [
            'user_id' => $buyer->id,
            'book_id' => $book->id,
        ]);
        $this->assertFalse(session()->has('pending_favorites'));

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('حذف از علاقه مندی ها')
            ->assertDontSee('افزودن به علاقه مندی ها');
    }

    public function test_logged_in_user_can_toggle_favorite(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $book = $this->createBookFor($seller);

        $this->actingAs($buyer)
            ->from(route('books.show', $book))
            ->post(route('favorites.toggle', $book->id))
            ->assertRedirect(route('books.show', $book));

        $this->assertDatabaseHas('favorites', [
            'user_id' => $buyer->id,
            'book_id' => $book->id,
        ]);

        $this->actingAs($buyer)
            ->from(route('books.show', $book))
            ->post(route('favorites.toggle', $book->id))
            ->assertRedirect(route('books.show', $book));

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $buyer->id,
            'book_id' => $book->id,
        ]);
    }
}
