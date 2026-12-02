<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddClassificationToPreAssessmentsTable extends Migration
{
    public function up()
    {
        Schema::table('pre_assessments', function (Blueprint $table) {
            $table->string('classification')->nullable();
        });
    }

    public function down()
    {
        Schema::table('pre_assessments', function (Blueprint $table) {
            $table->dropColumn('classification');
        });
    }
}
