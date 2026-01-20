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
        Schema::create('transparency_content', function (Blueprint $table) {
            $table->id();
            $table->enum('content_type', ['title', 'subtitle1', 'subtitle2', 'paragraph', 'image']);
            $table->integer('content_order');
            $table->string('title')->nullable();
            $table->string('subtitle1')->nullable();
            $table->string('subtitle2')->nullable();
            $table->text('paragraph')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index('content_type');
            $table->index('content_order');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transparency_content');
    }
};
