<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('vouchers', function (Blueprint $table) {
        $table->id();
        $table->string('voucher_number')->unique(); // رقم التذكرة
        $table->string('recipient_name');          // اسم العميل (المستلم)
        $table->string('storekeeper_name')->nullable(); // أمين المخزن
        $table->string('recipient_sig')->nullable();    // المستلم الفعلي
        $table->json('items'); // تخزين جدول الأصناف كـ JSON
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
