<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
           Schema::create('grades', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')
              ->constrained('students')
              ->onDelete('cascade');
        $table->string('subject');
        $table->string('quarter');
        $table->decimal('grade', 5, 2);
        $table->string('school_year');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('grades');
    }
};
