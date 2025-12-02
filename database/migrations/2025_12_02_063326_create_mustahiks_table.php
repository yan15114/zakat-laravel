<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mustahiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->bigInteger('pendapatan')->default(0);
            $table->integer('tanggungan')->default(0);
            $table->tinyInteger('rumah')->default(2);       // 1,2,3
            $table->tinyInteger('pekerjaan')->default(1);   // 0/1
            // prediction fields
            $table->tinyInteger('pred')->nullable();        // 0/1
            $table->float('confidence')->nullable();        // 0.0 - 1.0
            $table->string('label')->nullable();            // mustahik / bukan_mustahik
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mustahiks');
    }
};
