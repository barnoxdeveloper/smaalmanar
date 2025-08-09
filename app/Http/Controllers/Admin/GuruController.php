<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Redirect;
use File;

class GuruController extends Controller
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
        $items = Guru::orderBy('id', 'DESC')->get();
        return view('admin.guru.index_guru', compact('items','i'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->AdminAuthCheck();
        $akhir = Guru::max('id')+1;
        $title = 'Gr';
        $count = $title.'-'.$akhir;
        return view('admin.guru.create_guru', compact('count'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->AdminAuthCheck();
        $this->validate($request,[ 'id_guru' => 'required|min:1|max:20',
                                    'nama' => 'required|min:1|max:30',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'email' => 'required|min:1|max:40',
                                    'image' => 'required|file|nullable|mimes:png,jpeg,jpg|max:2000']);
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('image');
 
        $nama_file = $file->getClientOriginalName();
 
                // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'assets/guru/';
        $file->move($tujuan_upload,$nama_file);
 
        Guru::create([
            'id_guru' => $request->id_guru,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'email' => $request->email,
            'image' => $nama_file,
        ]);

        return redirect()->route('admin-guru.index')
                         ->with('success', 'Data Berhasil Dibuat!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Guru  $guru
     * @return \Illuminate\Http\Response
     */
    public function show(Guru $guru)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Guru  $guru
     * @return \Illuminate\Http\Response
     */
    public function edit($admin_guru)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_guru);
        $guru = Guru::findOrFail($dec);
        return view('admin.guru.edit_guru',compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Guru  $guru
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $admin_guru)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_guru);
        $this->validate($request,['nama' => 'required|min:1|max:30',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'email' => 'required|min:1|max:40',
                                    'image' => 'file|nullable|mimes:png,jpeg,jpg|max:2000',
                                    'gambar_old' => 'required'
                                ]);

        $data= array();
        $data['id_guru']=$request->id_guru;
        $data['nama']=$request->nama;
        $data['deskripsi']=$request->deskripsi;
        $data['email']=$request->email;
        $data['updated_at'] =new \DateTime();
        $old = $request->gambar_old;
        $image=$request->file('image');
        //jika gambar tidak di rubah
        if($request->file('image') == ""){
            $data['image']=$old;

        Guru::where('id', $dec)
              ->update($data);

        return redirect()->route('admin-guru.index')
                              ->with('success', 'guru Berhasil Dirubah Tanpa Merubah Gambar');
        }
        else if ($image) {
            //jika gambar  di rubah , maka unlink gambar yang lam
            $nama_file = $image->getClientOriginalName();
            $tujuan_upload = 'assets/guru/';
            $success = $image->move($tujuan_upload,$nama_file);

            if ($success) {
            $data['image']=$nama_file;
            //unlink($old);
            $gambar = Guru::where('id', $dec)->first();
            File::delete('assets/guru/'. $gambar->image);
            Guru::where('id', $dec)
              ->update($data);

            return redirect()->route('admin-guru.index')
                         ->with('success', 'guru Berhasil Dirubah Dengan Gambar');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Guru  $guru
     * @return \Illuminate\Http\Response
     */
    public function destroy($admin_guru)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_guru);
        $gambar = Guru::where('id',$dec)->first();
        // hapus data
        File::delete('assets/guru/'.$gambar->image);
        Guru::where('id',$dec)->delete();
        return redirect()->route('admin-guru.index')
                         ->with('success', 'Data Berhasil Dihapus');
    }
    
    public function change_status(Request $request, $id)
    {
        //login admin check
        $this->AdminAuthCheck();

        Guru::where('id', $id)
            ->update(['status' => $request->value]);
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
