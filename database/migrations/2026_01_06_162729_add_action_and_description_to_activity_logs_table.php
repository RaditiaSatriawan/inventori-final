<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'action')) {
                $table->string('action')->after('user_id');
            }

            if (!Schema::hasColumn('activity_logs', 'description')) {
                $table->text('description')->after('action');
            }
        });
    }

    public function down()
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasColumn('activity_logs', 'action')) {
                $table->dropColumn('action');
            }

            if (Schema::hasColumn('activity_logs', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
