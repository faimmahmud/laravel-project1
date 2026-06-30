<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema; // এটি স্কিমা তৈরির জন্য ব্যবহৃত হয়

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Route::create এর পরিবর্তে Schema::create ব্যবহার করা হয়েছে
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->date('date')->nullable();
            $table->json('services')->nullable(); // অ্যাপয়েন্টমেন্টের মাল্টিপল চেক-বক্স ডাটা সেভ করার জন্য
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
