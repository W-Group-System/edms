
<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewProcessIdToPreAssessmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pre_assessments', 'process_review_id')) {
            Schema::table('pre_assessments', function (Blueprint $table) {
                $table->string('process_review_id')->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('pre_assessments', 'process_review_id')) {
            Schema::table('pre_assessments', function (Blueprint $table) {
                $table->dropColumn('process_review_id');
            });
        }
    }
}
