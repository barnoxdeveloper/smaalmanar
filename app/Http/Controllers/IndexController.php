<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Slider;
use App\Models\Guru;
use App\Models\Kegiatan;
use App\Models\Ulasan;
use App\Models\Profile;
use App\Models\ContohFormulir;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mail;

class IndexController extends Controller
{
  public function index()
  {
    $slider = Slider::where('status', 'ACTIVE')->get();
    $guru = Guru::where('status', 'ACTIVE')->get();
    $kegiatan = Kegiatan::where('status', 'ACTIVE')->get();
    $ulasan = Ulasan::where('status', 'ACTIVE')->get();
    $profile = Profile::where('id', 1)->first();
    return view('user.pages.index', compact('slider','guru','kegiatan','ulasan','profile'));
  }

  public function about()
  {
    return view('user.pages.about');
  }

  public function formulir()
  {
    $reg = Str::random(3);
    $akhir = Pendaftaran::max('id')+1;
    $count = 'REG'.'-'.$reg.'-'.$akhir;
    $formulir = ContohFormulir::where('id', 1)->first();
    return view('user.pages.formulir', compact('count','formulir'));
  }

  public function send_email(Request $request)
    {
      try{
            Mail::send(['html' => 'user.pages.email_saran'], 
                array('email' => $request->email,
                      'saran' => $request->saran),
                 function($pesan) use($request){
                $pesan->to($request->penerima,'Kritik & Saran')->subject('Kritik & Saran');
                $pesan->from(env('MAIL_USERNAME','info@smaalmanarcibarusah.sch.id'),'Kritik & Saran Baru');
            });
        }catch (Exception $e){
            return response (['status' => false,'errors' => $e->getMessage()]);
        }

        return redirect()->route('index')
                         ->with('success', 'Terimakasih, Pesan Anda Berhasil Di Kirim');
    }
}
