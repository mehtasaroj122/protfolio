<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Saroj Kumar Mehta');
            $table->string('title')->default('Android & Web Developer');
            $table->text('bio')->nullable();
            $table->string('email')->default('mehtasaroj122@gmail.com');
            $table->string('phone')->default('+977 9807044875');
            $table->string('location')->default('Inaruwa, Sunsari, Nepal');
            $table->string('avatar')->nullable();
            $table->string('resume')->nullable();
            $table->string('github')->default('https://github.com/mehtasaroj122');
            $table->string('linkedin')->default('https://www.linkedin.com/in/saroj-mehta-585583376/');
            $table->string('availability')->default('Available for Work / Freelance / Internship');
            $table->json('typewriter_words')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('profiles'); }
};
