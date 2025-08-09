<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['image'];

	//inisalisasi nama tabel
	protected $table = 'tbl_profile';

    protected $hidden = [
        '',
    ];
	//mengisi timestaps (created _at dan update_at) di data base
    public $timestamps = true;
    //inisialisasi primarykey pada tabel
    protected $primaryKey = 'id';
}
