<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    if (!Schema::hasColumn('users', 'cart')) {
        Schema::table('users', function (Blueprint $table) {
            $table->json('cart')->nullable();
        });
    }
}

public function down(): void
{
    // فعلاً ستون cart حذف نشود
}
};
