<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * نمایش لیست کتاب‌ها در پنل مدیریت
     */
    public function index(Request $request)
    {
        $query = Book::with(['user', 'category', 'images']);

        // جستجو بر اساس عنوان، نویسنده یا شابک
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // فیلتر دسته‌بندی
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // فیلتر وضعیت موجودی
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('is_available', true);
            } elseif ($request->availability === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        $books = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    /**
     * نمایش جزئیات یک کتاب
     */
    public function show(Book $book)
    {
        $book->load([
            'user',
            'category',
            'images',
            'orderItems.order.user',
        ]);

        return view('admin.books.show', compact('book'));
    }

    /**
     * نمایش فرم ویرایش کتاب
     */
    public function edit(Book $book)
    {
        $book->load(['images', 'user', 'category']);

        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * ذخیره تغییرات کتاب
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,very_good,good,acceptable',
            'province' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_available' => 'nullable|boolean',
        ], [
            'title.required' => 'وارد کردن عنوان کتاب الزامی است.',
            'author.required' => 'وارد کردن نام نویسنده الزامی است.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category_id.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'price.required' => 'وارد کردن قیمت کتاب الزامی است.',
            'price.numeric' => 'قیمت کتاب باید عدد باشد.',
            'price.min' => 'قیمت کتاب نمی‌تواند کمتر از صفر باشد.',
            'condition.required' => 'انتخاب وضعیت ظاهری کتاب الزامی است.',
            'condition.in' => 'وضعیت ظاهری انتخاب‌شده معتبر نیست.',
        ]);

        $book->update([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'publisher' => $validated['publisher'] ?? null,
            'isbn' => $validated['isbn'] ?? null,
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'condition' => $validated['condition'],
            'province' => $validated['province'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'اطلاعات کتاب با موفقیت ویرایش شد.');
    }

    /**
     * حذف کتاب (حذف نرم)
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'کتاب با موفقیت حذف شد.');
    }
}
