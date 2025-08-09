<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Redirect;
use File;

class UlasanController extends Controller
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
        $items = Ulasan::orderBy('id', 'DESC')->get();
        return view('admin.ulasan.index_ulasan', compact('items','i'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->AdminAuthCheck();
        return view('admin.ulasan.create_ulasan');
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
        $messages = [
        'unique' => 'Nama File Sudah Ada!',
        ];
        $this->validate($request,[ 'nama' => 'required|min:1|max:50',
                                    'jurusan' => 'required|min:1|max:50',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'rating' => 'required|in:1,2,3,4,5',
                                    'image' => 'required|unique:tbl_ulasan,image|file|nullable|mimes:png,jpeg,jpg|max:2000'
                                ], $messages);
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('image');
 
        $nama_file = $file->getClientOriginalName();
 
                // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'assets/ulasan/';
        $file->move($tujuan_upload,$nama_file);
 
        Ulasan::create([
            'nama' => $request->nama,
            'jurusan' => $request->jurusan,
            'deskripsi' => $request->deskripsi,
            'rating' => $request->rating,
            'image' => $nama_file,
        ]);

        return redirect()->route('admin-ulasan.index')
                         ->with('success', 'Ulasan Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ulasan  $ulasan
     * @return \Illuminate\Http\Response
     */
    public function show(Ulasan $ulasan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ulasan  $ulasan
     * @return \Illuminate\Http\Response
     */
    public function edit($admin_ulasan)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_ulasan);
        $ulasan = Ulasan::findOrFail($dec);
        return view('admin.ulasan.edit_ulasan',compact('ulasan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ulasan  $ulasan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $admin_ulasan)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_ulasan);
        $this->validate($request,[ 'nama' => 'required|min:1|max:50',
                                    'jurusan' => 'required|min:1|max:50',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'rating' => 'required|in:1,2,3,4,5',
                                    'image' => 'file|nullable|mimes:png,jpeg,jpg|max:2000',
                                    'gambar_old' => 'required'
                                ]);

        $data= array();
        $data['nama']=$request->nama;
        $data['jurusan']=$request->jurusan;
        $data['deskripsi']=$request->deskripsi;
        $data['rating']=$request->rating;
        $data['updated_at'] =new \DateTime();
        $old = $request->gambar_old;
        $image=$request->file('image');
        //jika gambar tidak di rubah
        if($request->file('image') == ""){
            $data['image']=$old;

        Ulasan::where('id', $dec)
              ->update($data);

        return redirect()->route('admin-ulasan.index')
                              ->with('success', 'Data Berhasil Dirubah Tanpa Merubah Gambar');
        }
        else if ($image) {
            //jika gambar  di rubah , maka unlink gambar yang lam
            $nama_file = $image->getClientOriginalName();
            $tujuan_upload = 'assets/ulasan/';
            $success = $image->move($tujuan_upload,$nama_file);

            if ($success) {
            $data['image']=$nama_file;
            //unlink($old);
            $gambar = Ulasan::where('id', $dec)->first();
            File::delete('assets/ulasan/'. $gambar->image);
            Ulasan::where('id', $dec)
              ->update($data);

            return redirect()->route('admin-ulasan.index')
                         ->with('success', 'Data Berhasil Dirubah Dengan Gambar');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ulasan  $ulasan
     * @return \Illuminate\Http\Response
     */
    public function destroy($admin_ulasan)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_ulasan);
        $gambar = Ulasan::where('id',$dec)->first();
        // hapus data
        File::delete('assets/ulasan/'.$gambar->image);
        Ulasan::where('id',$dec)->delete();
        return redirect()->route('admin-ulasan.index')
                         ->with('success', 'Data Berhasil Dihapus');
    }

    public function change_status(Request $request, $id)
    {
        //login admin check
        $this->AdminAuthCheck();

        Ulasan::where('id', $id)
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
