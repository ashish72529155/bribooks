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
            $table->string('title')->index();
            $table->string('author')->index();
            $table->string('cover_image')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);
            $table->date('published_date')->nullable();
            $table->timestamps();
            $table->softDeletes(); // _deleted via deleted_at column (soft delete)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
