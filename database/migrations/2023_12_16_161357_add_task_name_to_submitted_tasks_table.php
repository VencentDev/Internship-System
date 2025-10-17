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
        Schema::table('submitted_tasks', function (Blueprint $table) {
            $table->string('task_name')->after('file_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('submitted_tasks', function (Blueprint $table) {
        $table->dropColumn('task_name');
    });
}
};
