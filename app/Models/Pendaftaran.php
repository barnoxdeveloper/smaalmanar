<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = ['id_pendaftaran','nama','jenis_kelamin','no_telepon',
    						'riwayat_penyakit','tempat_lahir','tanggal_lahir','tinggi_badan',
    						'berat_badan','sekolah_asal','alamat','agama',
    						'jarak_rumah_sekolah','nama_ayah','nama_ibu','pekerjaan_ayah',
    						'pekerjaan_ibu','penghasilan_ayah','penghasilan_ibu','penyakit_ayah',
    						'penyakit_ibu','dokumen','status'

    					];

	//inisalisasi nama tabel
	protected $table = 'tbl_pendaftaran';

    protected $hidden = [
        '',
    ];
	//mengisi timestaps (created _at dan update_at) di data base
    public $timestamps = true;
    //inisialisasi primarykey pada tabel
    protected $primaryKey = 'id';
}
