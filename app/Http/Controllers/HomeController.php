<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // دریافت تمام دسته‌بندی‌ها
        $categories = Category::all();

        // شروع جستجو در کتاب‌ها
        $query = Book::with(['category', 'user', 'images']);

        // جستجو بر اساس عنوان کتاب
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

        // نمایش فقط کتاب‌های موجود
        $query->where('is_available', 1);

        // مرتب‌سازی قیمت
        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        // صفحه‌بندی کتاب‌ها
        // نمایش ۵ کتاب در صفحه اصلی
        $books = $query->take(5)->get();

        return view('home', compact('categories', 'books'));
    }
}
