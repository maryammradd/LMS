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
    Schema::table('course_user', function (Blueprint $table) {
        if (!Schema::hasColumn('course_user', 'progress')) {
            $table->unsignedTinyInteger('progress')->default(0)->after('completed');
        }
    });
}

public function down()
{
    Schema::table('course_user', function (Blueprint $table) {
        $table->dropColumn('progress');
    });
}

};
