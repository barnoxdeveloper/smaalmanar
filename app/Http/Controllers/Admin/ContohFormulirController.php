<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContohFormulir;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Redirect;
use File;
use PDF;

class ContohFormulirController extends Controller
{
    public function index()
    {
        $this->AdminAuthCheck();
        $i = 1 ;
        $items = ContohFormulir::where('id', 1)->get();
        return view('admin.formulir.index_contohformulir', compact('items','i'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $this->AdminAuthCheck();
        // return view('admin.pendaftaran.create_contohformulir');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $this->AdminAuthCheck();
        // $this->validate($request,[ 'dokumen' => 'required|file|nullable|mimes:pdf|max:2000',
        //                         ]);
        // $id = $request->id;
        // // menyimpan data file yang diupload ke variabel $file
        // $file = $request->file('dokumen');
 
        // $dokumen = $id.'-'.$file->getClientOriginalName();
 
        //         // isi dengan nama folder tempat kemana file diupload
        // $tujuan_upload = 'assets/formulir/';
        // $file->move($tujuan_upload, $dokumen);
 
        // ContohFormulir::create([
        //     'dokumen' => $dokumen,
        // ]);

        // return redirect()->route('admin-contohformulir.index')
        //                  ->with('success');
        
    }

    public function show(Profile $profile)
    {
        //
    }

    public function edit($admin_contohformulir)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_contohformulir);
        $formulir = ContohFormulir::findOrFail($dec);
        return view('admin.formulir.edit_contohformulir',compact('formulir'));
    }

    public function update(Request $request, $admin_contohformulir)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_contohformulir);
        $this->validate($request,[ 'dokumen' => 'file|nullable|mimes:pdf|max:2000',
                                    'dokumen_old' => 'required'
                                ]);

        $data= array();
        $data['updated_at'] =new \DateTime();
        $old = $request->dokumen_old;
        $dokumen=$request->file('dokumen');

        if ($dokumen) {
            //jika dokumen  di rubah , maka unlink dokumen yang lain
            $nama_file = $dokumen->getClientOriginalName();
            $tujuan_upload = 'assets/formulir/';
            $success = $dokumen->move($tujuan_upload,$nama_file);

            if ($success) {
            $data['dokumen']=$nama_file;
            //unlink($old);
            $dokumen = ContohFormulir::where('id', $dec)->first();
            File::delete('assets/formulir/'. $dokumen->dokumen);
            ContohFormulir::where('id', $dec)
              ->update($data);

            return redirect()->route('admin-contohformulir.index')
                         ->with('success', 'Data Berhasil Dirubah');
            }
        }
    }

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
