<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    // نمایش فرم ثبت کتاب
    public function create()
    {
        if (! Auth::user()->hasCompletedAccountInfo()) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'برای ثبت کتاب ابتدا باید اطلاعات حساب کاربری خود را تکمیل کنید.');
        }

        $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    // ذخیره کتاب
    public function store(Request $request)
    {

        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! Auth::user()->hasCompletedAccountInfo()) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'برای ثبت کتاب ابتدا باید اطلاعات حساب کاربری خود را تکمیل کنید.');
        }

        $validated = $request->validateWithBag('book', [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,very_good,good,acceptable',
            'province' => 'required|string|max:100',

            'images' => 'required|array|min:1|max:10',
            'images.*' => 'required|image|mimes:jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'وارد کردن عنوان کتاب الزامی است.',
            'author.required' => 'وارد کردن نام نویسنده الزامی است.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'price.required' => 'وارد کردن قیمت الزامی است.',
            'condition.required' => 'انتخاب وضعیت ظاهری الزامی است.',
            'province.required' => 'انتخاب استان الزامی است.',
            'images.required' => 'حداقل یک تصویر انتخاب کنید.',
            'images.max' => 'حداکثر ۱۰ تصویر می‌توانید انتخاب کنید.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصاویر باید JPG، PNG یا WEBP باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۲ مگابایت باشد.',
        ]);

        $bookData = collect($validated)->except('images')->toArray();

        $bookData['user_id'] = Auth::id();

        DB::transaction(function () use ($bookData, $request) {

            $book = Book::create($bookData);

            foreach ($request->file('images') as $index => $image) {

                $path = $image->store('books', 'public');

                $book->images()->create([
                    'image' => $path,
                    'is_primary' => $index === 0,
                ]);
            }

        });

        return redirect('/')
            ->with('success', 'کتاب با موفقیت ثبت شد.');
    }

    // نمایش جزئیات یک کتاب
    public function show(Book $book)
    {
        $book->load(['category', 'user', 'images']);

        return view('books.show', compact('book'));
    }

    // نمایش تمام کتاب‌ها
    public function allBooks(Request $request)
    {
        $query = Book::with(['images', 'category'])
            ->where('is_available', true);

        // جستجوی عنوان و نویسنده
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // فیلتر دسته‌بندی
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // فیلتر وضعیت ظاهری
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // فیلتر استان
        if ($request->filled('province')) {
            $query->where('province', $request->province);
        }

        // حداقل قیمت
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // حداکثر قیمت
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // مرتب‌سازی
        switch ($request->get('sort', 'latest')) {

            case 'oldest':
                $query->oldest();
                break;

            case 'cheapest':
                $query->orderBy('price', 'asc');
                break;

            case 'expensive':
                $query->orderBy('price', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $books = $query->paginate(15)->withQueryString();

        $categories = Category::all();

        return view('books.index', compact(
            'books',
            'categories'
        ));
    }

    // نمایش کتاب‌های یک دسته‌بندی
    public function category(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $query = Book::with(['images', 'category'])
            ->where('category_id', $category->id)
            ->where('is_available', true);

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // وضعیت ظاهری
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // استان
        if ($request->filled('province')) {
            $query->where('province', $request->province);
        }

        // حداقل قیمت
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // حداکثر قیمت
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // مرتب‌سازی
        switch ($request->get('sort', 'latest')) {

            case 'oldest':
                $query->oldest();
                break;

            case 'cheapest':
                $query->orderBy('price', 'asc');
                break;

            case 'expensive':
                $query->orderBy('price', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $books = $query->paginate(15)->withQueryString();

        $categories = Category::all();

        return view('books.category', compact(
            'books',
            'category',
            'categories'
        ));
    }
}
