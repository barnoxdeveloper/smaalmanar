<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Session;
use File;
use Mail;
use PDF;

class PendaftaranController extends Controller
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
        $items = Pendaftaran::orderBy('id','DESC')->get();
        return view('admin.pendaftaran.index_pendaftaran', compact('items','i'));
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
        // $this->AdminAuthCheck();
        // $messages = [
        // 'unique' => 'ID Pendaftaran Sudah Ada!',
        // ];
        $this->validate($request,[ 'id_pendaftaran' => 'required|min:1|max:20|unique:tbl_pendaftaran,id_pendaftaran',
                                    'nama' => 'required|min:1|max:50',
                                    'jenis_kelamin' => 'required|in:LAKI-LAKI,PEREMPUAN',
                                    'no_telepon' => 'required|min:1|max:15',
                                    'riwayat_penyakit' => 'required|min:1|max:50',
                                    'tempat_lahir' => 'required|min:1|max:50',
                                    'tanggal_lahir' => 'required|date',
                                    'tinggi_badan' => 'required|min:1|max:3',
                                    'berat_badan' => 'required|min:1|max:3',
                                    'sekolah_asal' => 'required|min:1|max:225',
                                    'alamat' => 'required|min:1',
                                    'agama' => 'required|min:1|max:30',
                                    'jarak_rumah_sekolah' => 'required|min:1|max:5',
                                    'nama_ayah' => 'required|min:1|max:50',
                                    'nama_ibu' => 'required|min:1|max:50',
                                    'pekerjaan_ayah' => 'required|min:1|max:50',
                                    'pekerjaan_ibu' => 'required|min:1|max:50',
                                    'penghasilan_ayah' => 'required|min:1|max:50',
                                    'penghasilan_ibu' => 'required|min:1|max:50',
                                    'penyakit_ayah' => 'required|min:1|max:50',
                                    'penyakit_ibu' => 'required|min:1|max:50',
                                    'dokumen' => 'required|file|nullable|mimes:pdf|max:2000',
                                ],
                                [
                                    'id_pendaftaran.unique' => 'ID Pendaftaran Sudah Ada!',
                                    'nama.max' => 'Nama Max 50 Karakter',
                                    'no_telepon.max' => 'No Telepon Max 15 Karakter',
                                    'riwayat_penyakit.max' => 'Riwayat Penyakit Max 50 Karakter',
                                    'tempat_lahir.max' => 'Tempat Lahir Max 50 Karakter',
                                    'tinggi_badan.max' => 'Tinggi Badan Max 3 Karakter',
                                    'berat_badan.max' => 'Berat Badan Max 3 Karakter',
                                    'sekolah_asal.max' => 'Sekolah asal Max 225 Karakter',
                                    'jenis_kelamin.required' => 'Jenis Kelamin Harus Di Isi',
                                    'agama.required' => 'Agama Harus Di Isi',
                                    'jarak_rumah_sekolah.max' => 'jarak Rumah Ke Sekolah Max 5 Karakter',
                                    'nama_ayah.max' => 'Nama Ayah Max 50 Karakter',
                                    'nama_ibu.max' => 'Nama Ibu Max 50 Karakter',
                                    'pekerjaan_ayah.max' => 'Pekerjaan Ayah Max 50 Karakter',
                                    'pekerjaan_ibu.max' => 'Pekerjaan Ibu Max 50 Karakter',
                                    'penghasilan_ayah.max' => 'penghasilan Ayah Max 50 Karakter',
                                    'penghasilan_ibu.max' => 'Penghasilan Ibu Max 50 Karakter',
                                    'penyakit_ayah.max' => 'Penyakit Ayah Max 50 Karakter',
                                    'penyakit_ibu.max' => 'Penyakit Ibu Max 50 Karakter',
                                    'dokumen.mimes' => 'Dokumen Harus PDF dan maksimal 2 mb',
                                    'dokumen.max' => 'Dokumen Harus PDF dan maksimal 2 mb',
                                ]);
        $id = $request->id_pendaftaran;
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('dokumen');
 
        $dokumen = $id.'-'.$file->getClientOriginalName();
 
                // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'assets/pendaftaran/';
        $file->move($tujuan_upload, $dokumen);
 
        Pendaftaran::create([
            'id_pendaftaran' => $request->id_pendaftaran,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telepon' => $request->no_telepon,
            'riwayat_penyakit' => $request->riwayat_penyakit,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'sekolah_asal' => $request->sekolah_asal,
            'alamat' => $request->alamat,
            'agama' => $request->agama,
            'jarak_rumah_sekolah' => $request->jarak_rumah_sekolah,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'penghasilan_ayah' => $request->penghasilan_ayah,
            'penghasilan_ibu' => $request->penghasilan_ibu,
            'penyakit_ayah' => $request->penyakit_ayah,
            'penyakit_ibu' => $request->penyakit_ibu,
            'dokumen' => $dokumen,
        ]);

        try{
            Mail::send(['html' => 'admin.pendaftaran.email_pendaftaran'], 
                array('id_pendaftaran' => $request->id_pendaftaran,
                      'nama' => $request->nama,
                      'no_telepon' => $request->no_telepon),
                 function($pesan) use($request){
                $pesan->to($request->penerima,'Pendaftaran Online')->subject('Pendaftaran Baru');
                $pesan->from(env('MAIL_USERNAME','info@smaalmanarcibarusah.sch.id'),'Pendaftaran Online Baru');
            });
        }catch (Exception $e){
            return response (['status' => false,'errors' => $e->getMessage()]);
        }

        return redirect()->route('formulir-ppdb')
                         ->with('success', 'Pendaftaran Berhasil, ini adalah nomor pendaftaran anda '.$id.', Mohon Simpan Nomor Pendaftaran Anda, dan segera melakukan verifikasi ke pihak sekolah masksimal 7 hari setelah melakukan pendaftaran');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Http\Response
     */
    public function show($admin_pendaftaran)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_pendaftaran);
        $pendaftaran = Pendaftaran::findOrFail($dec);
        return view('admin.pendaftaran.show_pendaftaran', compact('pendaftaran'));  
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Http\Response
     */
    public function edit($admin_pendaftaran)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_pendaftaran);
        $pendaftaran = Pendaftaran::findOrFail($dec);
        return view('admin.pendaftaran.edit_pendaftaran', compact('pendaftaran'));  
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $admin_pendaftaran)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_pendaftaran);
        $this->validate($request,[  'id_pendaftaran' => 'required|min:1|max:20',
                                    'nama' => 'required|min:1|max:50',
                                    'jenis_kelamin' => 'required|in:LAKI-LAKI,PEREMPUAN',
                                    'no_telepon' => 'required|min:1|max:15',
                                    'riwayat_penyakit' => 'required|min:1|max:255',
                                    'tempat_lahir' => 'required|min:1|max:50',
                                    'tanggal_lahir' => 'required|date',
                                    'tinggi_badan' => 'required|min:1|max:11',
                                    'berat_badan' => 'required|min:1|max:10',
                                    'sekolah_asal' => 'required|min:1|max:225',
                                    'alamat' => 'required|min:1',
                                    'agama' => 'required|min:1|max:30',
                                    'jarak_rumah_sekolah' => 'required|min:1|max:5',
                                    'nama_ayah' => 'required|min:1|max:50',
                                    'nama_ibu' => 'required|min:1|max:50',
                                    'pekerjaan_ayah' => 'required|min:1|max:50',
                                    'pekerjaan_ibu' => 'required|min:1|max:50',
                                    'penghasilan_ayah' => 'required|min:1|max:50',
                                    'penghasilan_ibu' => 'required|min:1|max:50',
                                    'penyakit_ayah' => 'required|min:1|max:50',
                                    'penyakit_ibu' => 'required|min:1|max:50',
                                    'dokumen' => 'file|nullable|mimes:pdf|max:2000',
                                    'gambar_old' => 'required|min:3'
                                ]);
        $data= array();
        $data['id_pendaftaran']=$request->id_pendaftaran;
        $data['nama']=$request->nama;
        $data['jenis_kelamin'] = $request->jenis_kelamin;
        $data['no_telepon']=$request->no_telepon;
        $data['riwayat_penyakit']=$request->riwayat_penyakit;
        $data['tempat_lahir'] = $request->tempat_lahir;
        $data['tanggal_lahir']=$request->tanggal_lahir;
        $data['tinggi_badan']=$request->tinggi_badan;
        $data['berat_badan']=$request->berat_badan;
        $data['sekolah_asal'] = $request->sekolah_asal;
        $data['alamat']=$request->alamat;
        $data['agama']=$request->agama;
        $data['jarak_rumah_sekolah']=$request->jarak_rumah_sekolah;
        $data['nama_ayah'] = $request->nama_ayah;
        $data['nama_ibu']=$request->nama_ibu;
        $data['pekerjaan_ayah'] = $request->pekerjaan_ayah;
        $data['pekerjaan_ibu']=$request->pekerjaan_ibu;
        $data['penghasilan_ayah'] = $request->penghasilan_ayah;
        $data['penghasilan_ibu']=$request->penghasilan_ibu;
        $data['penyakit_ayah'] = $request->penyakit_ayah;
        $data['penyakit_ibu']=$request->penyakit_ibu;
        $data['updated_at'] = new \DateTime();
        $old = $request->gambar_old;
        $dokumen=$request->file('dokumen');
            //jika gambar tidak di rubah
        if($request->file('dokumen') == ""){
            $data['dokumen']=$old;

        Pendaftaran::where('id',$dec)
              ->update($data);
        
        return redirect()->route('admin-pendaftaran.index')
                              ->with('success', 'Data Berhasil Dirubah Tanpa Merubah Gambar');
        }
        else if ($dokumen) {
            //jika gambar  di rubah , maka unlink gambar yang lam
            $nama_file = $dokumen->getClientOriginalName();
            $tujuan_upload = 'assets/pendaftaran/';
            $success=$dokumen->move($tujuan_upload,$nama_file);

            if ($success) {
            $data['dokumen']=$nama_file;
            //unlink($old);
            $gambar = Pendaftaran::where('id', $dec)->first();
            File::delete('assets/pendaftaran/'. $gambar->dokumen);
            Pendaftaran::where('id', $dec)
              ->update($data);

            return redirect()->route('admin-pendaftaran.index')
                         ->with('success', 'Data Berhasil Dirubah Dengan Gambar');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Http\Response
     */
    public function destroy($admin_pendaftaran)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_pendaftaran);
        $gambar = Pendaftaran::where('id', $dec)->first();
        // hapus data
        File::delete('assets/fotopendaftaran/'. $gambar->dokumen);
        Pendaftaran::where('id',$dec)->delete();
        return redirect()->route('admin-pendaftaran.index')
                         ->with('success', 'Data Berhasil Dihapus');
    }

    public function change_status(Request $request, $id)
    {
        //login admin check
        $this->AdminAuthCheck();

        Pendaftaran::where('id', $id)
            ->update(['status' => $request->value]);
    }

    public function print_pendaftaran($id)
    {
        $this->AdminAuthCheck();

        $dec = decrypt($id);
        // ambil data yg di edit berdasarkan id yg di pilih
        $pendaftaran = Pendaftaran::findOrFail($dec);

        $image = 'backend/img/logo-al-manar.png';

        $date = date('d-m-Y');
          
        $pdf = PDF::loadView('admin.pendaftaran.print_pendaftaran',compact('pendaftaran','image','date'));
        // $customPaper = array( 0,0,800,1000 );
        // $pdf->setPaper($customPaper);
        $pdf->setPaper('a4', 'potrait');
        return $pdf->stream();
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
