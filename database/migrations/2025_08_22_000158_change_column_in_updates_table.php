<?php

use DeepCopy\TypeFilter\ShallowCopyFilter;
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
        if(Schema::hasTable('updates'))
        {
            Schema::table('updates', function (Blueprint $table) {
                if(!Schema::hasColumn('description','updates')){
                    $table->text('description')->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('updates', function (Blueprint $table) {
            //
        });
    }
};
