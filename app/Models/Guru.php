<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = ['id_guru','nama','deskripsi','email','image','status'];

	//inisalisasi nama tabel
	protected $table = 'tbl_guru';

    protected $hidden = [
        '',
    ];
	//mengisi timestaps (created _at dan update_at) di data base
    public $timestamps = true;
    //inisialisasi primarykey pada tabel
    protected $primaryKey = 'id';
}
