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
        Schema::table('employer_section_email_addresses', function (Blueprint $table) {
            $table->dropForeign(['section_id']);
            $table->dropColumn('section_id');


            $table->string('section_code')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employer_section_email_addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('section_id')->after('id');
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');

            $table->dropColumn('section_code');
        });
    }
};
