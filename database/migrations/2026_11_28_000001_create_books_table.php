<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->text('synopsis')->default('');
            $table->string('publisher')->default('');
            $table->string('isbn')->default('');
            $table->string('category')->default('Umum');
            $table->string('type')->default('buku'); // buku | majalah | koran
            $table->unsignedInteger('stock')->default(1);
            $table->unsignedInteger('total_stock')->default(1);
            $table->string('cover_color')->default('#3b6ea5');
            $table->json('sample_content')->nullable();
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->timestamp('borrowed_at');
            $table->timestamp('due_at');
            $table->timestamp('returned_at')->nullable();
            $table->unsignedInteger('fine')->default(0);
            $table->string('status')->default('active'); // active | returned
            $table->timestamps();
        });

        Schema::create('wishlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'book_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlist');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('books');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
