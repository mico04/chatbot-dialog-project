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
        Schema::create('dialogs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_input_id')->nullable();
            $table->foreign('user_input_id')->references('id')->on('user_inputs')->onDelete('cascade');
            $table->unsignedBigInteger('robot_response_id')->nullable();
            $table->foreign('robot_response_id')->references('id')->on('robot_responses')->onDelete('cascade');
            $table->unsignedBigInteger('parent_dialog_id')->nullable();
            $table->foreign('parent_dialog_id')->references('id')->on('dialogs')->onDelete('cascade');
            $table->unsignedBigInteger('section_id')->nullable();
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            $table->boolean('for_recovery')->default(FALSE);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dialogs');
    }
};
