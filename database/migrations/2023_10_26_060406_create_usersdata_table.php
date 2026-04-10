<?php 

// database/migrations/YYYY_MM_DD_create_usersdata_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersdataTable extends Migration
{
    public function up()
    {
        Schema::create('usersdata', function (Blueprint $table) {
            $table->id();
            $table->string('user_f_name');
            $table->string('l_name');
            $table->string('u_email')->unique();
            $table->string('u_address');
            $table->string('u_type');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usersdata');
    }
}
