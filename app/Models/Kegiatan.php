<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = ['nama_kegiatan','deskripsi','nama_ketua','image','status','date'];

	//inisalisasi nama tabel
	protected $table = 'tbl_kegiatan';

    protected $hidden = [
        '',
    ];
	//mengisi timestaps (created _at dan update_at) di data base
    public $timestamps = true;
    //inisialisasi primarykey pada tabel
    protected $primaryKey = 'id';
}
