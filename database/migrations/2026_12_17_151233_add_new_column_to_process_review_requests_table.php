<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewColumnToProcessReviewRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasColumn('process_review_requests', 'original_attachment_pdf')) {
            Schema::table('process_review_requests', function (Blueprint $table) {
                $table->string('original_attachment_pdf')->nullable()->after('report_attachment');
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
        if(Schema::hasColumn('process_review_requests', 'original_attachment_pdf')) {
            Schema::table('process_review_requests', function (Blueprint $table) {
                $table->dropColumn('original_attachment_pdf');
            });
        }
    }

    
}
