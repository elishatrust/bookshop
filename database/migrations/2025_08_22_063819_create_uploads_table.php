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
        if(!Schema::hasTable('uploads'))
        { 
            Schema::create('uploads', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->decimal('selling_price',10,2)->default(0);
                $table->decimal('discount',10,2)->default(0);
                $table->text('description')->nullable();
                $table->string('attachment')->nullable();
                $table->unsignedInteger('status')->default(0);
                $table->unsignedInteger('archive')->default(0);
                $table->unsignedInteger('created_by');
                $table->unsignedInteger('updated_by');
                $table->timestamps();

                $table->foreign('created_by')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');

                $table->foreign('updated_by')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
                    
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};
