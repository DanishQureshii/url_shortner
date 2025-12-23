<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('author_by')->nullable();
            $table->string('created_by_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->unsignedInteger('tot_generated_url')->default(0);
            $table->unsignedBigInteger('tot_url_hits')->default(0);
            $table->rememberToken();
            $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
