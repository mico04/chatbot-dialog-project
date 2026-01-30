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
        Schema::table('user_input_email_sends', function (Blueprint $table) {
            $table->dropForeign(['user_input_id']);
            $table->dropColumn('user_input_id');

            $table->unsignedBigInteger('tag_id')->after('id');
            $table->foreign('tag_id')->references('id')->on('tags')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_input_email_sends', function (Blueprint $table) {
            $table->unsignedBigInteger('user_input_id');
            $table->foreign('user_input_id')->references('id')->on('user_inputs')->onDelete('cascade');

            $table->dropForeign(['tag_id']);
            $table->dropColumn('tag_id');
        });

    }
};
