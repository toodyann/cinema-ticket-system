<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('movies', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('genre', 40);
            $table->text('synopsis')->nullable();
            $table->boolean('published')->default(false);
            $table->timestamps();
            $table->index(['published', 'genre', 'title']);
        });

        Schema::create('halls', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hall_id')->constrained()->restrictOnDelete();
            $table->string('row_label', 8);
            $table->unsignedInteger('number');
            $table->timestamps();
            $table->unique(['hall_id', 'row_label', 'number']);
        });

        Schema::create('screenings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('movie_id')->constrained()->restrictOnDelete();
            $table->foreignId('hall_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->unsignedInteger('price_cents');
            $table->timestamps();
            $table->index(['movie_id', 'starts_at']);
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('screening_id')->constrained()->restrictOnDelete();
            $table->foreignId('seat_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('price_cents');
            $table->timestamps();
            $table->unique(['screening_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        foreach (['bookings', 'screenings', 'seats', 'halls', 'movies', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
