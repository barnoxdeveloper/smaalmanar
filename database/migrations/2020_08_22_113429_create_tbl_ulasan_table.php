<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblUlasanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_ulasan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->string('jurusan', 50);
            $table->string('deskripsi', 225);
            $table->enum('rating', ['1','2','3','4','5']);
            $table->text('image');
            $table->enum('status', ['ACTIVE','NON-ACTIVE'])->default('NON-ACTIVE');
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
        Schema::dropIfExists('tbl_ulasan');
    }
}
