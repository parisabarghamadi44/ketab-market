<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * تنظیمات پیش‌فرض سایت
     */
    public const DEFAULTS = [
        'site_name' => 'کتاب‌مارکت',
        'site_email' => 'info@ketabmarket.ir',
        'site_phone' => '02112345678',
        'site_address' => 'تهران، تهرانپارس، بلوار پروین، ساختمان پردیس، واحد 2',
        'footer_about' => 'کتاب‌مارکت بستری برای خرید و فروش کتاب‌های تخصصی دست‌دوم است. با ما کتاب‌های مورد نظرت را پیدا کن و به کتاب‌ها فرصت دوباره بده.',
        'instagram_url' => '',
        'telegram_url' => '',
        'whatsapp_url' => '',
        'bale_url' => '',
        'eitaa_url' => '',
    ];

    /**
     * نمایش فرم تنظیمات
     */
    public function index()
    {
        $settings = array_merge(
            self::DEFAULTS,
            array_filter(
                Setting::toArrayOfValues(),
                fn ($value) => $value !== null
            )
        );

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * ذخیره تنظیمات
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:50',
            'site_address' => 'nullable|string|max:500',
            'footer_about' => 'nullable|string|max:2000',
            'instagram_url' => 'nullable|url|max:255',
            'telegram_url' => 'nullable|url|max:255',
            'whatsapp_url' => 'nullable|url|max:255',
            'bale_url' => 'nullable|url|max:255',
            'eitaa_url' => 'nullable|url|max:255',
        ], [
            'site_name.required' => 'وارد کردن نام سایت الزامی است.',
            'site_email.email' => 'ایمیل وارد شده معتبر نیست.',
            'instagram_url.url' => 'آدرس اینستاگرام باید یک آدرس معتبر باشد.',
            'telegram_url.url' => 'آدرس تلگرام باید یک آدرس معتبر باشد.',
            'whatsapp_url.url' => 'آدرس واتساپ باید یک آدرس معتبر باشد.',
            'bale_url.url' => 'آدرس بله باید یک آدرس معتبر باشد.',
            'eitaa_url.url' => 'آدرس ایتا باید یک آدرس معتبر باشد.',
        ]);

        foreach (self::DEFAULTS as $key => $default) {
            Setting::set($key, $validated[$key] ?? '');
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'تنظیمات سایت با موفقیت ذخیره شد.');
    }
}
