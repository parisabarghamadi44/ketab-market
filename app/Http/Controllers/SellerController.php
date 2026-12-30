<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SellerController extends Controller
{
    // نمایش پنل فروشنده
    public function index(Request $request)
    {
        $books = Book::where('user_id', Auth::id())
            ->select('books.*')
            ->with('images')

            // جستجو بر اساس نام کتاب و نویسنده
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })

            // فیلتر وضعیت کتاب
            // فیلتر وضعیت کتاب
            ->when($request->filled('status'), function ($query) use ($request) {

                if ($request->status === 'sold') {

                    // کتاب فروخته شده
                    $query->whereHas('orderItems', function ($q) {
                        $q->whereHas('order', function ($order) {
                            $order->where('payment_status', 'paid')
                                ->where('status', '!=', 'cancelled');
                        });
                    });

                } elseif ($request->status === 'reserved') {

                    // کتاب رزرو شده
                    $query->whereHas('orderItems', function ($q) {
                        $q->whereHas('order', function ($order) {
                            $order->where('payment_status', 'pending')
                                ->where('status', '!=', 'cancelled');
                        });
                    });

                } elseif ($request->status === 'unsold') {

                    // کتاب فروخته نشده و رزرو نشده
                    $query->whereDoesntHave('orderItems', function ($q) {
                        $q->whereHas('order', function ($order) {
                            $order->where('status', '!=', 'cancelled')
                                ->where(function ($payment) {
                                    $payment->where('payment_status', 'paid')
                                        ->orWhere('payment_status', 'pending');
                                });
                        });
                    });

                }

            })
            // تعداد سفارش‌های پرداخت‌شده
            ->selectSub(function ($query) {
                $query->from('order_items')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereColumn('order_items.book_id', 'books.id')
                    ->where('orders.payment_status', 'paid')
                    ->where('orders.status', '!=', 'cancelled')
                    ->selectRaw('COUNT(*)');
            }, 'paid_order_items_count')

            // تعداد سفارش‌های رزروشده
            ->selectSub(function ($query) {
                $query->from('order_items')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereColumn('order_items.book_id', 'books.id')
                    ->where('orders.payment_status', 'pending')
                    ->where('orders.status', '!=', 'cancelled')
                    ->selectRaw('COUNT(*)');
            }, 'reserved_order_items_count')

            ->latest()
            ->get();

        $totalBooks = Book::where('user_id', Auth::id())->count();

        return view('seller.dashboard', compact(
            'books',
            'totalBooks'
        ));
    }

    // نمایش پروفایل عمومی فروشنده
    public function profile($id)
    {
        $seller = User::findOrFail($id);

        $books = Book::where('user_id', $seller->id)
            ->where('is_available', 1)
            ->with('images')
            ->latest()
            ->get();

        $totalBooks = $books->count();

        return view('seller.profile', compact(
            'seller',
            'books',
            'totalBooks'
        ));
    }

    // بررسی مالکیت کتاب
    private function findMyBook($id)
    {
        return Book::where('user_id', Auth::id())
            ->findOrFail($id);
    }

    // بررسی فروخته شدن کتاب
    private function hasPaidOrders($book)
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.book_id', $book->id)
            ->where('orders.payment_status', 'paid')
            ->exists();
    }

    // بررسی رزرو بودن کتاب
    private function hasActiveOrders($book)
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.book_id', $book->id)
            ->where('orders.payment_status', 'pending')
            ->where('orders.status', '!=', 'cancelled')
            ->exists();
    }

    // نمایش فرم ویرایش
    public function edit($id)
    {
        $book = $this->findMyBook($id);

        if ($this->hasPaidOrders($book)) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'این کتاب فروخته شده و امکان ویرایش آن وجود ندارد.');
        }
        if ($this->hasActiveOrders($book)) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'این کتاب رزرو شده و امکان ویرایش آن وجود ندارد.');
        }

        $categories = Category::all();

        return view('seller.edit', compact(
            'book',
            'categories'
        ));
    }

    // ذخیره تغییرات کتاب
    public function update(Request $request, $id)
    {
        $book = Book::where('user_id', Auth::id())
            ->with('images')
            ->findOrFail($id);

        if ($this->hasPaidOrders($book)) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'این کتاب فروخته شده و امکان ویرایش آن وجود ندارد.');
        }
        if ($this->hasActiveOrders($book)) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'این کتاب رزرو شده و امکان ویرایش آن وجود ندارد.');
        }

        $validated = $request->validateWithBag('sellerBook', [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:new,very_good,good,acceptable',
            'province' => 'required|string|max:100',

            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|distinct|exists:book_images,id',

            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'وارد کردن عنوان کتاب الزامی است.',
            'author.required' => 'وارد کردن نام نویسنده الزامی است.',
            'price.required' => 'وارد کردن قیمت کتاب الزامی است.',
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'condition.required' => 'انتخاب وضعیت ظاهری الزامی است.',
            'province.required' => 'انتخاب استان الزامی است.',
            'images.max' => 'حداکثر ۱۰ تصویر جدید می‌توانید انتخاب کنید.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۲ مگابایت باشد.',
        ]);

        $deleteIds = $validated['delete_images'] ?? [];
        $newImages = $request->file('images', []);

        $currentCount = $book->images()->count();

        $validDeleteCount = $book->images()
            ->whereIn('id', $deleteIds)
            ->count();

        if ($validDeleteCount !== count($deleteIds)) {
            return back()->withErrors([
                'images' => 'تصاویر انتخاب‌شده معتبر نیستند.',
            ], 'sellerBook')->withInput();
        }

        $remainingCount = $currentCount - $validDeleteCount;
        $newCount = count($newImages);
        // جلوگیری از حذف تمام تصاویر کتاب
        if ($remainingCount + $newCount < 1) {

            return back()->with(
                'error',
                'اجازه حذف تمام تصاویر کتاب را ندارید!'
            )->withInput();

        }

        if ($remainingCount + $newCount > 10) {
            return back()->withErrors([
                'images' => 'تعداد تصاویر نهایی کتاب نباید بیشتر از ۱۰ عدد باشد.',
            ], 'sellerBook')->withInput();
        }

        DB::transaction(function () use (
            $book,
            $validated,
            $deleteIds,
            $newImages
        ) {
            $book->update(
                collect($validated)
                    ->except(['images', 'delete_images'])
                    ->toArray()
            );

            foreach ($deleteIds as $imageId) {
                $image = $book->images()
                    ->findOrFail($imageId);

                Storage::disk('public')->delete($image->image);

                $image->delete();
            }

            foreach ($newImages as $image) {
                $path = $image->store('books', 'public');

                $book->images()->create([
                    'image' => $path,
                    'is_primary' => false,
                ]);
            }

            if (! $book->images()->where('is_primary', true)->exists()) {
                $firstImage = $book->images()->oldest()->first();

                if ($firstImage) {
                    $firstImage->update(['is_primary' => true]);
                }
            }
        });

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'اطلاعات و تصاویر کتاب با موفقیت ویرایش شدند.');
    }

    // حذف کتاب
    // حذف کتاب توسط فروشنده
    public function destroy($id)
    {
        $book = Book::where('user_id', Auth::id())
            ->findOrFail($id);

        // حذف نرم کتاب
        $book->delete();

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'کتاب با موفقیت حذف شد.');
    }

    // تغییر وضعیت موجودی
    public function toggleAvailability($id)
    {
        $book = $this->findMyBook($id);

        if ($this->hasPaidOrders($book)) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'وضعیت موجودی کتاب فروخته شده قابل تغییر نیست.');
        }

        if ($this->hasActiveOrders($book)) {
            return redirect()
                ->route('seller.dashboard')
                ->with('error', 'کتاب رزرو شده است و امکان تغییر وضعیت موجودی آن وجود ندارد.');
        }

        $book->is_available = ! $book->is_available;
        $book->save();

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'وضعیت موجودی کتاب تغییر کرد.');
    }
}
