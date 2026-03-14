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
       Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('student_number')->unique();
        $table->string('first_name');
        $table->string('last_name');
        $table->date('birthdate');
        $table->text('address');
        $table->string('parent_name');
        $table->string('parent_email')->unique();
        $table->string('parent_password');
        $table->string('photo')->nullable();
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
        Schema::dropIfExists('students');
    }
};
