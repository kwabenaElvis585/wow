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
        Schema::create('recent_changes_logs', function (Blueprint $table) {
            $table->id();

            $table->string('file_image_name');
            $table->string('background_color');
            $table->string('color');
            $table->string('caption')->nullable();
            $table->text('paragraph_text')->nullable();
            $table->bigInteger('page_section_id')->unsigned();
            $table->foreign('page_section_id')->references('id')->on('client_page_sections')->onDelete('cascade');
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recent_changes_logs');
    }
};
