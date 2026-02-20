<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKeluargaHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('keluarga_histori', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('keluarga_id');
            $table->string('column_name');
            //kolom old_value dan new_value bertipe int 
            $table->integer('old_value')->nullable();
            $table->integer('new_value')->nullable();
            $table->integer('user_id'); // The admin who approved the change
            $table->timestamps();

            
        });
    }

    public function down()
    {
        Schema::dropIfExists('keluarga_histories');
    }
}