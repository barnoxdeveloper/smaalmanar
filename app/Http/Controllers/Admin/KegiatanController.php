<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class KegiatanController extends Controller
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
        $items = Kegiatan::orderBy('id', 'DESC')->get();
        return view('admin.kegiatan.index_kegiatan', compact('items','i'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->AdminAuthCheck();
        return view('admin.kegiatan.create_kegiatan');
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
        $this->validate($request,[ 'nama_kegiatan' => 'required|min:1|max:50',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'nama_ketua' => 'required|min:1|max:30',
                                    'image' => 'required|unique:tbl_kegiatan,image|file|nullable|mimes:png,jpeg,jpg|max:2000',
                                    'date' => 'required|date',
                                ], $messages);
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('image');
        $nama_file = $file->getClientOriginalName();
        // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'assets/kegiatan/';
        $file->move($tujuan_upload,$nama_file);
        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'deskripsi' => $request->deskripsi,
            'nama_ketua' => $request->nama_ketua,
            'image' => $nama_file,
            'date' => $request->date,
        ]);
        return redirect()->route('admin-kegiatan.index')
                         ->with('success', 'Kegiatan Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Kegiatan  $kegiatan
     * @return \Illuminate\Http\Response
     */
    public function show(Kegiatan $kegiatan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Kegiatan  $kegiatan
     * @return \Illuminate\Http\Response
     */
    public function edit($admin_kegiatan)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_kegiatan);
        $kegiatan = Kegiatan::findOrFail($dec);
        return view('admin.kegiatan.edit_kegiatan',compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kegiatan  $kegiatan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $admin_kegiatan)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_kegiatan);
        $this->validate($request,
            [
                'nama_kegiatan' => 'required|min:1|max:50',
                'deskripsi' => 'required|min:1|max:225',
                'nama_ketua' => 'required|min:1|max:30',
                'image' => 'file|nullable|mimes:png,jpeg,jpg|max:2000',
                'gambar_old' => 'required',
                'date' => 'required|date',
            ]);

        $data= array();
        $data['nama_kegiatan']=$request->nama_kegiatan;
        $data['deskripsi']=$request->deskripsi;
        $data['nama_ketua']=$request->nama_ketua;
        $data['date']=$request->date;
        $data['updated_at'] =new \DateTime();
        $old = $request->gambar_old;
        $image=$request->file('image');
        //jika gambar tidak di rubah
        if($request->file('image') == ""){
            $data['image']=$old;

            Kegiatan::where('id', $dec)->update($data);

            return redirect()->route('admin-kegiatan.index')
                                ->with('success', 'Data Berhasil Dirubah Tanpa Merubah Gambar');
        }
        else if ($image) {
            //jika gambar  di rubah , maka unlink gambar yang lam
            $nama_file = $image->getClientOriginalName();
            $tujuan_upload = 'assets/kegiatan/';
            $success = $image->move($tujuan_upload,$nama_file);

            if ($success) {
                $data['image']=$nama_file;
                //unlink($old);
                $gambar = Kegiatan::where('id', $dec)->first();
                File::delete('assets/kegiatan/'. $gambar->image);
                Kegiatan::where('id', $dec)->update($data);

                return redirect()->route('admin-kegiatan.index')
                         ->with('success', 'Data Berhasil Dirubah Dengan Gambar');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Kegiatan  $kegiatan
     * @return \Illuminate\Http\Response
     */
    public function destroy($admin_kegiatan)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_kegiatan);
        $gambar = Kegiatan::where('id',$dec)->first();
        // hapus data
        File::delete('assets/kegiatan/'.$gambar->image);
        Kegiatan::where('id',$dec)->delete();
        return redirect()->route('admin-kegiatan.index')
                         ->with('success', 'Data Berhasil Dihapus');
    }

    public function change_status(Request $request, $id)
    {
        //login admin check
        $this->AdminAuthCheck();

        Kegiatan::where('id', $id)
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
