<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Guru;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use App\Models\Slider;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Session;
use Hash;
use Cache;

class AdminController extends Controller
{
    // login function start / view login admin
    public function admin_login()
    {
        return view('admin.admin_login');
    }
    //  function login admin 
    public function admin_login_check(Request $request)
    {   
        
        $this->validate($request,[
        'admin_email' => 'required|email|min:6|max:50',
        'admin_password' => 'required|min:5|max:50'
        ]);

        $data = Admin::where('admin_email' , $request->admin_email)->first();
        if($data){ 
            if(Hash::check($request->admin_password, $data->admin_password)){
                Session::put('id_admin',$data->id_admin);
                Session::put('admin_name',$data->admin_name);
                return Redirect::to('/administrator');
            }else{
                return Redirect::to('/administrator-login')->with(['notif' => 'Email Or Password Invalid!'])->send();
            }
        }else{
                return Redirect::to('/administrator-login')->with(['notif' => 'Email Or Password Invalid!'])->send();
            }
    }
    //  function logout admin 
    public function admin_logout()
    {
        Session::flush();
        Cache::flush();
        Session::regenerate();
        return Redirect::to('/administrator-login');
    }
    
    // login function end

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->AdminAuthCheck();
        $guru = Guru::all()->count();
        $kegiatan = Kegiatan::all()->count();
        $pendaftaran_dibaca = Pendaftaran::where('status', 'DIBACA')->count();
        $pendaftaran_belum = Pendaftaran::where('status', 'BELUM-DIBACA')->count();
        $slider = Slider::all()->count();
        $ulasan = Ulasan::all()->count();
        return view('admin.dashboard', compact('guru','kegiatan','pendaftaran_dibaca','pendaftaran_belum','slider','ulasan'));
    }

    //  function admin auth checks 
    public function AdminAuthCheck()
    {
        $admin_id=Session::get('id_admin');
        if ($admin_id) {
            return;
        }else{
            // Session::put('notif', 'Login Please!!');
            return Redirect::to('/administrator-login')->with(['notif' => 'Login Please'])->send();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function destroy(Admin $admin)
    {
        //
    }
}
