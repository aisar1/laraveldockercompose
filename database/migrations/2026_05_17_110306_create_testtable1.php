<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('testtable1', function (Blueprint $table) {
            $table->id(); // Creates an auto-incrementing primary key
            
            // Add your custom columns here:
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('testtable1');
    }
};
