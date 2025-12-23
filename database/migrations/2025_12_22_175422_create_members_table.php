<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->tinyInteger('author_by')->default(3)->comment('3 = member');
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->integer('tot_generated_url')->default(0);
        $table->integer('tot_url_hits')->default(0);
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
