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
        Schema::create('sf10_uploads', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')
              ->constrained('students')
              ->onDelete('cascade');
        $table->string('file_path');
        $table->timestamp('uploaded_at')->useCurrent();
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
        Schema::dropIfExists('sf10_uploads');
    }
};
