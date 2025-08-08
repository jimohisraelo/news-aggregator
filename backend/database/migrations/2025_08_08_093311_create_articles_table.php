<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
        $table->string('source_name');
        $table->string('author')->nullable();
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('url');
        $table->string('url_to_image')->nullable();
        $table->timestamp('published_at');
        $table->string('category')->nullable();
        $table->timestamps();
        $table->unique(['source_name', 'title']); // avoid duplicates
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }


};
