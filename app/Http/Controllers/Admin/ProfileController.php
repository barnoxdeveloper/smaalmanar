<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Redirect;
use File;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->AdminAuthCheck();
        $i = 1 ;
        $items = Profile::where('id', 1)->get();
        return view('admin.profile.index_profile', compact('items','i'));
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
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function show(Profile $profile)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function edit($admin_profile)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_profile);
        $profile = Profile::findOrFail($dec);
        return view('admin.profile.edit_profile',compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $admin_profile)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_profile);
        $this->validate($request,[ 'image' => 'file|nullable|mimes:png,jpeg,jpg|max:2000',
                                    'gambar_old' => 'required'
                                ]);

        $data= array();
        $data['updated_at'] =new \DateTime();
        $old = $request->gambar_old;
        $image=$request->file('image');

        if ($image) {
            //jika gambar  di rubah , maka unlink gambar yang lam
            $nama_file = $image->getClientOriginalName();
            $tujuan_upload = 'assets/profile/';
            $success = $image->move($tujuan_upload,$nama_file);

            if ($success) {
            $data['image']=$nama_file;
            //unlink($old);
            $gambar = Profile::where('id', $dec)->first();
            File::delete('assets/profile/'. $gambar->image);
            Profile::where('id', $dec)
              ->update($data);

            return redirect()->route('admin-profile.index')
                         ->with('success', 'Data Berhasil Dirubah');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Profile  $profile
     * @return \Illuminate\Http\Response
     */
    public function destroy(Profile $profile)
    {
        //
    }

    public function AdminAuthCheck()
    {
        $admin_id=Session::get('id_admin');
        if ($admin_id) {
            return;
        }else{
            return Redirect::to('/administrator-login')->with(['notif' => 'Login Please'])->send();
        }
    }
}
