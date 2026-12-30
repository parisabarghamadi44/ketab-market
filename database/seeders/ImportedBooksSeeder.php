<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Imports real books from IranKetab (https://www.iranketab.ir).
 *
 * Run with: php artisan db:seed --class=ImportedBooksSeeder
 *
 * Prices were checked on 2026-12-25 and are stored in toman.
 * The seeder is idempotent: books are matched by ISBN and cover files use a
 * stable name, so running it again updates the existing records.
 */
class ImportedBooksSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('role', 'admin')->orderBy('id')->first()
            ?? User::orderBy('id')->first();

        if (! $seller) {
            throw new RuntimeException('برای وارد کردن کتاب‌ها ابتدا باید حداقل یک کاربر در سایت وجود داشته باشد.');
        }

        foreach ($this->books() as $data) {
            $category = Category::where('slug', $data['category_slug'])->firstOrFail();

            // Download and validate the cover before touching the database.
            $imagePath = $this->existingCoverPath($data['isbn']) ?? $this->downloadCover($data['cover_url'], $data['isbn']);

            $book = Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                [
                    'user_id' => $seller->id,
                    'category_id' => $category->id,
                    'title' => $data['title'],
                    'author' => $data['author'],
                    'publisher' => $data['publisher'],
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'condition' => 'new',
                    'image' => null,
                    'is_available' => true,
                ]
            );

            $primaryImage = $book->images()->orderByDesc('is_primary')->orderBy('id')->first();

            if ($primaryImage) {
                $primaryImage->update([
                    'image' => $imagePath,
                    'is_primary' => true,
                ]);

                $book->images()->whereKeyNot($primaryImage->id)->delete();
            } else {
                $book->images()->create([
                    'image' => $imagePath,
                    'is_primary' => true,
                ]);
            }

            $this->command?->info("کتاب «{$book->title}» با شناسه {$book->id} ثبت شد.");
        }
    }

    private function existingCoverPath(string $isbn): ?string
    {
        foreach (['jpg', 'png', 'webp'] as $extension) {
            $path = "books/imported-{$isbn}.{$extension}";

            if (Storage::disk('public')->exists($path)) {
                return $path;
            }
        }

        return null;
    }

    private function downloadCover(string $url, string $isbn): string
    {
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (compatible; BookMarketImporter/1.0)',
            'Referer' => 'https://www.iranketab.ir/',
        ])->timeout(60)->get($url);

        if (! $response->successful()) {
            throw new RuntimeException("دریافت تصویر کتاب با شابک {$isbn} ناموفق بود: HTTP {$response->status()}");
        }

        $contents = $response->body();
        $imageInfo = @getimagesizefromstring($contents);

        if ($imageInfo === false) {
            throw new RuntimeException("فایل دریافتی برای کتاب با شابک {$isbn} تصویر معتبری نیست.");
        }

        $extension = match ($imageInfo['mime'] ?? '') {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $path = "books/imported-{$isbn}.{$extension}";
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function books(): array
    {
        return [
            [
                'title' => 'آموزش گام به گام زبان برنامه‌نویسی پایتون',
                'author' => 'نوشین امیری',
                'publisher' => 'آذرفر',
                'isbn' => '978-6223563089',
                'price' => 2391300,
                'category_slug' => 'programming',
                'description' => 'این کتاب برای یادگیری گام‌به‌گام پایتون از صفر نوشته شده و با توضیحات ساده، مثال‌های متعدد و تمرین‌های عملی، مفاهیم پایه برنامه‌نویسی را آموزش می‌دهد. تمرین‌ها به گونه‌ای طراحی شده‌اند که خواننده بتواند آموخته‌های خود را در نوشتن برنامه‌های واقعی به کار بگیرد.',
                'source_url' => 'https://www.iranketab.ir/book/177678-step-by-step-tutorial-on-python-programming-language',
                'cover_url' => 'https://www.iranketab.ir/Images/ProductImages/50a6cf685b934841ad64e37e47a1b119.jpg',
            ],
            [
                'title' => 'درآمدی بر هوش مصنوعی',
                'author' => 'سید هادی صادقی',
                'publisher' => 'سمت',
                'isbn' => '978-6000240127',
                'price' => 837000,
                'category_slug' => 'artificial-intelligence',
                'description' => 'این کتاب نگاهی جامع و میان‌رشته‌ای به هوش مصنوعی دارد و از مبانی و الگوریتم‌های اولیه تا یادگیری عمیق را بررسی می‌کند. ابعاد فلسفی، شناختی و اخلاقی هوش مصنوعی در کنار کاربردهای آن در اقتصاد، سلامت، امنیت و آموزش از موضوعات اصلی کتاب است.',
                'source_url' => 'https://www.iranketab.ir/book/187657-an-introduction-to-artificial-intelligence',
                'cover_url' => 'https://www.iranketab.ir/Images/ProductImages/82780d9b14d04e90b0ab66182382444b.jpg',
            ],
            [
                'title' => 'آموزش گام به گام SQL',
                'author' => 'رمضان عباس‌نژادورزی، عین‌الله جعفرنژاد قمی',
                'publisher' => 'علوم رایانه',
                'isbn' => '978-9646864795',
                'price' => 765000,
                'category_slug' => 'database',
                'description' => 'این کتاب با زبانی ساده و مثال‌های متعدد، زبان SQL را برای کار با پایگاه‌های داده آموزش می‌دهد. خواننده با اجرای دستورها در SQL Server، مفاهیم ذخیره و بازیابی اطلاعات، پرس‌وجونویسی و مدیریت پایگاه داده را گام‌به‌گام می‌آموزد.',
                'source_url' => 'https://www.iranketab.ir/book/94113-sql',
                'cover_url' => 'https://www.iranketab.ir/Images/ProductImages/bd1231242c494688b9ee8367fb106261.jpg',
            ],
            [
                'title' => 'طراحی صفحات وب از مقدماتی تا پیشرفته',
                'author' => 'مصطفی یوسفی رامندی',
                'publisher' => 'دیباگران تهران',
                'isbn' => '978-6222188146',
                'price' => 680000,
                'category_slug' => 'web-design',
                'description' => 'این کتاب راهنمای عملی طراحی و برنامه‌نویسی وب از سطح مقدماتی تا پیشرفته است. با HTML و CSS ساختار و ظاهر سایت را می‌سازید، با PHP و MySQL آن را پویا می‌کنید و در ادامه با اصول طراحی رابط کاربری و پروژه‌های کاربردی آشنا می‌شوید.',
                'source_url' => 'https://www.iranketab.ir/book/135841-web-design',
                'cover_url' => 'https://www.iranketab.ir/Images/ProductImages/a5dd55400366406e8f9417c6e0d3308e.jpg',
            ],
            [
                'title' => 'امنیت شبکه و ابزارهای تست نفوذ',
                'author' => 'ابوالفضل یوسفی راد، مادح شکری',
                'publisher' => 'دیباگران تهران',
                'isbn' => '978-6001245169',
                'price' => 720000,
                'category_slug' => 'network-security',
                'description' => 'این کتاب مفاهیم پایه امنیت شبکه را همراه با ابزارهای عملی تست نفوذ آموزش می‌دهد. رمزهای عبور، بدافزارها، شنود شبکه و امنیت شبکه‌های بی‌سیم از محورهای اصلی آن است و روش‌های مقابله با حملات هکری به‌صورت گام‌به‌گام توضیح داده می‌شود.',
                'source_url' => 'https://www.iranketab.ir/book/135859-network-security-basics-and-penetration-testing-tools',
                'cover_url' => 'https://www.iranketab.ir/Images/ProductImages/91173f231bf445d4908dc7f12bb37d26.jpg',
            ],
        ];
    }
}
