<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // نمایش کتاب های مورد علاقه
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $books = $user->favorites()
            ->with(['category', 'user', 'images'])
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('favorites.index', compact('books'));
    }

    // افزودن یا حذف کتاب از علاقه مندی
    public function toggle($id)
    {
        $book = Book::findOrFail($id);

        if (! Auth::check()) {
            $pendingFavorites = session()->get('pending_favorites', []);
            $pendingFavorites[] = $book->id;

            session()->put('pending_favorites', array_values(array_unique($pendingFavorites)));
            session()->put('url.intended', route('books.show', $book->id));

            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        $user->favorites()->toggle($book->id);

        return redirect()->back()
            ->with('success', 'لیست علاقه مندی ها به روز شد.');
    }
}
