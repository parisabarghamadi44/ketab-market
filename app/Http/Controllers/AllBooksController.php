<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class AllBooksController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['images', 'category']);

        // جستجوی عنوان و نویسنده
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // فیلتر دسته‌بندی
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // حداقل قیمت
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // حداکثر قیمت
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // فیلتر وضعیت ظاهری کتاب
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // مرتب‌سازی
        $sort = $request->get('sort', 'latest');

        switch ($sort) {

            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;

            case 'cheapest':
                $query->orderBy('price', 'asc');
                break;

            case 'expensive':
                $query->orderBy('price', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $books = $query->paginate(15)->withQueryString();

        $categories = Category::all();

        return view('books.index', compact(
            'books',
            'categories'
        ));
    }
}
