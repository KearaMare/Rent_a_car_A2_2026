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
        Schema::create('vehicule_type', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });

        Schema::create('vehicule', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->integer('year');
            $table->decimal('price_per_day', 10, 2);
            $table->integer('doors')->nullable();
            $table->enum('fuel_type', ['essence', 'diesel', 'électrique', 'hybride']);
            $table->boolean('air_conditioning')->default(false);
            $table->integer('seats')->nullable();
            $table->enum('transmission', ['automatique', 'manuelle']);
            $table->foreignId('vehicule_type_id')->nullable()->constrained('vehicule_type')->onDelete('set null');
        });

        Schema::create('vehicule_photo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicule_id')->constrained('vehicule')->onDelete('cascade');
            $table->string('image_url');
            $table->integer('display_order')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('vehicule_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicule_id')->constrained('vehicule')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_available')->default(true);
        });

        Schema::create('reservation', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->foreignId('vehicule_id')->constrained('vehicule')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamp('created_at')->useCurrent();
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->decimal('total_price', 10, 2);
        });

        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });

        Schema::create('vehicule_equipment', function (Blueprint $table) {
            $table->foreignId('vehicule_id')->constrained('vehicule')->onDelete('cascade');
            $table->foreignId('equipment_id')->constrained('equipment')->onDelete('cascade');
            $table->primary(['vehicule_id', 'equipment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicule_equipment');
        Schema::dropIfExists('reservation');
        Schema::dropIfExists('vehicule_availability');
        Schema::dropIfExists('vehicule_photo');
        Schema::dropIfExists('vehicule');
        Schema::dropIfExists('vehicule_type');
        Schema::dropIfExists('equipment');
    }
};
