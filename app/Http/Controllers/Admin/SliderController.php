<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Redirect;
use File;

class SliderController extends Controller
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
        $items = Slider::orderBy('id', 'ASC')->get();
        return view('admin.slider.index_slider', compact('items','i'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->AdminAuthCheck();
        return view('admin.slider.create_slider');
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
        $this->validate($request,[ 'title' => 'required|min:1|max:225',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'image' => 'required|unique:tbl_slider,image|file|nullable|mimes:png,jpeg,jpg|max:2000'
                                ], $messages);
        // menyimpan data file yang diupload ke variabel $file
        $file = $request->file('image');
 
        $nama_file = $file->getClientOriginalName();
 
                // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'assets/slider/';
        $file->move($tujuan_upload,$nama_file);
 
        Slider::create([
            'title' => $request->title,
            'deskripsi' => $request->deskripsi,
            'image' => $nama_file,
        ]);

        return redirect()->route('admin-slider.index')
                         ->with('success', 'Gambar Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function edit($admin_slider)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_slider);
        $slider = Slider::findOrFail($dec);
        return view('admin.slider.edit_slider',compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $admin_slider)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_slider);
        $this->validate($request,[ 'title' => 'required|min:1|max:225',
                                    'deskripsi' => 'required|min:1|max:225',
                                    'image' => 'file|nullable|mimes:png,jpeg,jpg|max:2000',
                                    'gambar_old' => 'required'
                                ]);

        $data= array();
        $data['title']=$request->title;
        $data['deskripsi']=$request->deskripsi;
        $data['updated_at'] =new \DateTime();
        $old = $request->gambar_old;
        $image=$request->file('image');
        //jika gambar tidak di rubah
        if($request->file('image') == ""){
            $data['image']=$old;

        Slider::where('id', $dec)
              ->update($data);

        return redirect()->route('admin-slider.index')
                              ->with('success', 'Data Berhasil Dirubah Tanpa Merubah Gambar');
        }
        else if ($image) {
            //jika gambar  di rubah , maka unlink gambar yang lam
            $nama_file = $image->getClientOriginalName();
            $tujuan_upload = 'assets/slider/';
            $success = $image->move($tujuan_upload,$nama_file);

            if ($success) {
            $data['image']=$nama_file;
            //unlink($old);
            $gambar = Slider::where('id', $dec)->first();
            File::delete('assets/slider/'. $gambar->image);
            Slider::where('id', $dec)
              ->update($data);

            return redirect()->route('admin-slider.index')
                         ->with('success', 'Data Berhasil Dirubah Dengan Gambar');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function destroy($admin_slider)
    {
        $this->AdminAuthCheck();
        $dec = decrypt($admin_slider);
        $gambar = Slider::where('id',$dec)->first();
        // hapus data
        File::delete('assets/slider/'.$gambar->image);
        Slider::where('id',$dec)->delete();
        return redirect()->route('admin-slider.index')
                         ->with('success', 'Data Berhasil Dihapus');
    }
    
    public function change_status(Request $request, $id)
    {
        //login admin check
        $this->AdminAuthCheck();

        Slider::where('id', $id)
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
