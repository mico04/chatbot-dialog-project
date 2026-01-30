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
        Schema::create('user_input_email_sends', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_input_id');
            $table->foreign('user_input_id')->references('id')->on('user_inputs')->onDelete('cascade');
            $table->unsignedBigInteger('email_address_id');
            $table->foreign('email_address_id')->references('id')->on('email_addresses')->onDelete('cascade');
            $table->string('required_input_label');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_input_email_sends');
    }
};
