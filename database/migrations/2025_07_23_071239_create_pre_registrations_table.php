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
        Schema::create('pre_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->default('');
            $table->string('nickname')->default('');
            $table->foreignId('church_id')->constrained('churches')->onDelete('cascade');
            $table->foreignId('circuit_id')->constrained('circuits')->onDelete('cascade');
            $table->foreignId('zone_id')->constrained('zones')->onDelete('cascade');
            $table->integer('age');
            $table->enum('role', ['delegate', 'pastor', 'driver', 'guardian', 'working committee' ]);
            $table->enum('is_pk', ['yes', 'no'])->default('no');
            $table->text('concerns')->nullable();
            $table->timestamps();

            $table->unique(['last_name', 'first_name', 'suffix', 'church_id'], 'unique_delegate_per_church');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pre_registrations');
    }
};
