<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $fillable = ['nama','jurusan','deskripsi','rating','image','status'];

	//inisalisasi nama tabel
	protected $table = 'tbl_ulasan';

    protected $hidden = [
        '',
    ];
	//mengisi timestaps (created _at dan update_at) di data base
    public $timestamps = true;
    //inisialisasi primarykey pada tabel
    protected $primaryKey = 'id';
}
