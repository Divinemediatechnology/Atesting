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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            
            // RIGHT EYE (OD)
            $table->decimal('right_sph', 5, 2)->nullable();
            $table->decimal('right_cyl', 5, 2)->nullable();
            $table->integer('right_axis')->nullable(); // 0-180
            $table->string('right_vision')->nullable(); // Distance / Near
            
            // LEFT EYE (OS)
            $table->decimal('left_sph', 5, 2)->nullable();
            $table->decimal('left_cyl', 5, 2)->nullable();
            $table->integer('left_axis')->nullable(); // 0-180
            $table->string('left_vision')->nullable(); // Distance / Near
            
            // EXTRA
            $table->decimal('add_value', 5, 2)->nullable();
            $table->decimal('pd', 5, 2)->nullable();
            
            $table->string('prescription_file')->nullable(); // Uploaded prescription file path
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
