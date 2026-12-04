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
    Schema::create('books', function (Blueprint $table) {
        $table->id('book_id');

        $table->string('ISBN', 20)->unique();
        $table->string('Category', 100);
        $table->string('Title');
        $table->string('Author', 100);
        $table->unsignedSmallInteger('year');
        $table->unsignedInteger('quantity')->default(0);
        $table->string('shelf', 50);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
