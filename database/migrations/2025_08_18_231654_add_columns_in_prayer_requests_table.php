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
        if(Schema::hasTable('prayer_requests'))
        {
            Schema::table('prayer_requests', function (Blueprint $table) {
                
                if(!Schema::hasColumn('prayer_requests','status'))
                {
                    $table->unsignedInteger('status')->default(0)->after('message');
                }

                if(!Schema::hasColumn('prayers_requests','archive'))
                {
                    $table->unsignedInteger('archive')->default(0)->after('message');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('prayer_requests')) {
            Schema::table('prayer_requests', function (Blueprint $table) {
                if (Schema::hasColumn('prayer_requests', 'status')) {
                    $table->dropColumn('status');
                }

                if (Schema::hasColumn('prayer_requests', 'archive')) {
                    $table->dropColumn('archive');
                }
            });
        }
    }
};
