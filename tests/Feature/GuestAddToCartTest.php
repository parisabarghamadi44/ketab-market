<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\CreatesStoreSchema;
use Tests\TestCase;

class GuestAddToCartTest extends TestCase
{
    use CreatesStoreSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createStoreSchema();
    }

    public function test_guest_sees_add_to_cart_button(): void
    {
        $seller = User::factory()->create();
        $book = $this->createBookFor($seller);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('افزودن به سبد خرید')
            ->assertSee(route('cart.add', $book->id), false);
    }

    public function test_guest_is_redirected_to_login_and_then_cart_with_book_added(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $book = $this->createBookFor($seller);

        $this->post(route('cart.add', $book->id))
            ->assertRedirect(route('login'))
            ->assertSessionHas('cart', fn (mixed $cart): bool => $cart === [$book->id => 1])
            ->assertSessionHas('url.intended', route('cart.index'));

        $this->post(route('login.store'), [
            'email' => $buyer->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('cart.index'));

        $this->assertAuthenticatedAs($buyer);
        $this->assertSame([$book->id => 1], session('cart'));
        $this->assertSame([$book->id => 1], $buyer->fresh()->cart);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($book->title);
    }

    public function test_book_owner_does_not_see_add_to_cart_button(): void
    {
        $seller = User::factory()->create();
        $book = $this->createBookFor($seller);

        $this->actingAs($seller)
            ->get(route('books.show', $book))
            ->assertOk()
            ->assertDontSee(route('cart.add', $book->id), false);
    }
}
