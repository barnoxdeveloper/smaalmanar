<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblPendaftaranTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('id_pendaftaran', 20);
            $table->string('nama', 50);
            $table->enum('jenis_kelamin', ['LAKI-LAKI','PEREMPUAN']);
            $table->string('no_telepon', 15);
            $table->string('riwayat_penyakit', 50);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->integer('tinggi_badan');
            $table->integer('berat_badan');
            $table->string('sekolah_asal', 225);
            $table->text('alamat');
            $table->string('agama', 30);
            $table->decimal('jarak_rumah_sekolah', 4,1);
            $table->string('nama_ayah', 50);
            $table->string('nama_ibu', 50);
            $table->string('pekerjaan_ayah', 50);
            $table->string('pekerjaan_ibu', 50);
            $table->string('penghasilan_ayah', 50);
            $table->string('penghasilan_ibu', 50);
            $table->string('penyakit_ayah', 50)->nullable();
            $table->string('penyakit_ibu', 50)->nullable();
            $table->text('dokumen');
            $table->enum('status', ['DIBACA','BELUM-DIBACA'])->default('BELUM-DIBACA');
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
        Schema::dropIfExists('tbl_pendaftaran');
    }
}
