<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = ['title','deskripsi','image','status'];

	//inisalisasi nama tabel
	protected $table = 'tbl_slider';

    protected $hidden = [
        '',
    ];
	//mengisi timestaps (created _at dan update_at) di data base
    public $timestamps = true;
    //inisialisasi primarykey pada tabel
    protected $primaryKey = 'id';
}
