<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewProcessReviewIdToChangeRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('change_requests', 'process_review_id')) {
            Schema::table('change_requests', function (Blueprint $table) {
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
        if (Schema::hasColumn('change_requests', 'process_review_id')) {
            Schema::table('change_requests', function (Blueprint $table) {
                $table->dropColumn('process_review_id');
            });
        }
    }
}