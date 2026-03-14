<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSf10UploadsTable extends Migration
{
    public function up()
    {
        Schema::create('sf10_uploads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id'); // link to students table
            $table->string('file_path'); // stored file path
            $table->string('original_name'); // original file name
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sf10_uploads');
    }
}
