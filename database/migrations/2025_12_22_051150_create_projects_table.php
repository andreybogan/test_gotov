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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('slug', 128)->unique();
            $table->text('description');
            $table->enum('status', ['черновик', 'активен', 'закрыт'])->default('черновик');
            $table->dateTime('start_at');
            $table->longText('sub_description')->nullable();
            $table->unsignedInteger('donation_amount')->default(0);
            $table->integer('sort_order')->default(10000000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
