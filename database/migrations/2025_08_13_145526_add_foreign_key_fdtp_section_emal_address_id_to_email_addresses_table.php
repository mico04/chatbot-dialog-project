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
        Schema::table('email_addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('employer_section_email_address_id')->after('section_id')->nullable();
            $table->foreign('employer_section_email_address_id')->references('id')->on('employer_section_email_addresses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_addresses', function (Blueprint $table) {
            $table->dropForeign(['employer_section_email_address_id']);
            $table->dropColumn('employer_section_email_address_id');
        });
    }
};
