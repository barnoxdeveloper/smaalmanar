<!DOCTYPE html>
<html lang="id">
  <head>
    <title>SMA AL-MANAR CIBARUSAH</title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="shortcut icon" href="{{url('backend/img/logo-al-manar.png')}}">
    @include('user.includes.style')
    <style type="text/css">
      .kuning{
        color: #f0fc03;
      }
    </style>

  </head>

  <body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">
    <button onclick="topFunction()" id="myBtn" title="Go to top"><i class="fa fa-arrow-up"></i></button>
    <!-- PRE LOADER -->
    <section class="preloader">
      <div class="spinner">
        <span class="spinner-rotate"></span>
      </div>
    </section>

    <!-- MENU -->
    <section class="navbar custom-navbar navbar-fixed-top" role="navigation">
      <div class="container">
        <div class="navbar-header">
            <button class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
              <span class="icon icon-bar"></span>
              <span class="icon icon-bar"></span>
              <span class="icon icon-bar"></span>
            </button>
            <!-- lOGO TEXT HERE -->
            <a href="{{url('/')}}" class="navbar-brand">SMA AL-MANAR</a>
        </div>

        <!-- MENU LINKS -->
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav navbar-right">
              <li style="font-size: 20px"><a href="{{ route('index') }}"><b style="color: black"><i class="fa fa-home"></i> Halaman Utama</b></a></li>
            </ul>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-sm-12">
            <form id="contact-form" role="form" action="{{ route('admin-pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="section-title text-center">
                <img src="{{url('backend/img/logo-al-manar.png')}}"> <br> <br>
              </div>

              {{-- background masih putih --}}
              <div class="text-center">
                @if ($message = Session::get('success'))
                  <div class="alert alert-success m-2">
                    <h4 style="color: #000">{{ $message }}</h4>
                  </div>
                @endif
              </div>

              <div class="text-center">
                <h1>Formulir Pendaftaran</h1><br>
                <h4>*<a href="{{url('/assets/formulir/'.$formulir->dokumen)}}" download><u class="kuning">Download</u></a> Contoh Pengisian Formulir yang Benar</h4><br>
              </div>
              
              <div class="form-group row">
                <input type="hidden" value="{{ $count }}" name="id_pendaftaran" readonly="">
                <input type="hidden" value="pendaftaran@smaalmanarcibarusah.sch.id" name="penerima" readonly="">
                <div class="col-md-6 col-sm-6">
                   <input type="text" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama Lengkap" name="nama" required="" value="{{ old('nama') }}">
                   @error('nama') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                <div class="col-md-3 col-sm-3">
                   <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Tempat Lahir" name="tempat_lahir" required="" value="{{ old('tempat_lahir') }}">
                   @error('tempat_lahir') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                <div class="col-md-3 col-sm-3">
                   <input type="text" placeholder="Tanggal Lahir DD/MM/YYYY"
                    onfocus="(this.type='date')" class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir" required="" value="{{ old('tanggal_lahir') }}">
                   @error('tanggal_lahir') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>

              <div class="form-group row">
                  <div class="col-md-3 col-sm-3">
                     <input type="number" class="form-control @error('no_telepon') is-invalid @enderror" placeholder="Nomor Telepon" name="no_telepon" required="" value="{{ old('no_telepon') }}">
                     @error('no_telepon') <div class="h4 kuning">{{$message}}</div> @enderror
                  </div>

                  <div class="col-md-3 col-sm-3">         
                    <input type="text" class="form-control @error('riwayat_penyakit') is-invalid @enderror" placeholder="Riwayat Penyakit" name="riwayat_penyakit" required="" value="{{ old('riwayat_penyakit') }}">
                    @error('riwayat_penyakit') <div class="h4 kuning">{{$message}}</div> @enderror
                  </div>

                  <div class="col-md-3 col-sm-3">
                    <select class="form-control @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin">
                      <option value="" disabled selected>Pilih Jenis Kelamin</option>
                      <option value="LAKI-LAKI">Laki-Laki</option>
                      <option value="PEREMPUAN">Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <div class="h4 kuning">{{$message}}</div> @enderror
                  </div>

                  <div class="col-md-3 col-sm-3">
                    <select class="form-control @error('agama') is-invalid @enderror" name="agama">
                      <option value="" disabled selected>Pilih Agama</option>
                      <option value="Islam">Islam</option>
                      <option value="Kristen">Kristen</option>
                      <option value="Hindu">Hindu</option>
                      <option value="Budha">Budha</option>
                      <option value="Lainnya">Lainnya</option>
                    </select>
                    @error('agama') <div class="h4 kuning">{{$message}}</div> @enderror
                  </div>
              </div>

              <div class="form-group row">                          
                <div class="col-lg-12 col-sm-12">
                  <textarea class="form-control @error('alamat') is-invalid @enderror" rows="4" placeholder="Alamat" name="alamat" required="">{{ old('alamat') }}</textarea>
                  @error('alamat') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>
              <div class="form-group row">

                <div class="col-md-3 col-sm-3">         
                  <input type="text" class="form-control @error('sekolah_asal') is-invalid @enderror" placeholder="Asal Sekolah" name="sekolah_asal" required="" value="{{ old('sekolah_asal') }}">
                  @error('sekolah_asal') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>

                <div class="col-md-3 col-sm-3">         
                  <input type="number" step="any" class="form-control @error('jarak_rumah_sekolah') is-invalid @enderror" placeholder="Jarak Rumah Ke Sekolah ( KM )" name="jarak_rumah_sekolah" required="" value="{{ old('jarak_rumah_sekolah') }}">
                  @error('jarak_rumah_sekolah') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                
                <div class="col-md-3 col-sm-3">         
                  <input type="number" class="form-control @error('tinggi_badan') is-invalid @enderror" placeholder="Tinggi Badan ( CM )" name="tinggi_badan" required="" value="{{ old('tinggi_badan') }}">
                  <h4 kuning>@error('tinggi_badan') <div class="h4 kuning">{{$message}}</div> @enderror</h4 kuning>
                </div>
                
                <div class="col-md-3 col-sm-3">         
                  <input type="number" class="form-control @error('berat_badan') is-invalid @enderror" placeholder="Berat Badan ( KG )" name="berat_badan" required="" value="{{ old('berat_badan') }}">
                  @error('berat_badan') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6 col-sm-6">
                  <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror" placeholder="Nama Ayah" name="nama_ayah" required="" value="{{ old('nama_ayah') }}">
                  @error('nama_ayah') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                <div class="col-md-6 col-sm-6">
                  <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" placeholder="Nama Ibu" name="nama_ibu" required="" value="{{ old('nama_ibu') }}">
                  @error('nama_ibu') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6 col-sm-6">
                  <input type="text" class="form-control @error('pekerjaan_ayah') is-invalid @enderror" placeholder="Pekerjaan Ayah" name="pekerjaan_ayah" required="" value="{{ old('pekerjaan_ayah') }}">
                  @error('pekerjaan_ayah') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                <div class="col-md-6 col-sm-6">
                  <input type="text" class="form-control @error('pekerjaan_ibu') is-invalid @enderror" placeholder="Pekerjaan Ibu" name="pekerjaan_ibu" required="" value="{{ old('pekerjaan_ibu') }}">
                  @error('pekerjaan_ibu') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6 col-sm-6">
                  <input type="number" class="form-control @error('penghasilan_ayah') is-invalid @enderror" placeholder="Penghasilan Ayah" name="penghasilan_ayah" required="" value="{{ old('penghasilan_ayah') }}">
                  @error('penghasilan_ayah') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                <div class="col-md-6 col-sm-6">
                  <input type="number" class="form-control @error('penghasilan_ibu') is-invalid @enderror" placeholder="Penghasilan Ibu" name="penghasilan_ibu" required="" value="{{ old('penghasilan_ibu') }}">
                  @error('penghasilan_ibu') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6 col-sm-6">
                  <input type="text" class="form-control @error('penyakit_ayah') is-invalid @enderror" placeholder="Riwayat Penyakit Ayah" name="penyakit_ayah" required="" value="{{ old('penyakit_ayah') }}">
                  @error('penyakit_ayah') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
                <div class="col-md-6 col-sm-6">
                  <input type="text" class="form-control @error('penyakit_ibu') is-invalid @enderror" placeholder="Riwayat Penyakit Ibu" name="penyakit_ibu" required="" value="{{ old('penyakit_ibu') }}">
                  @error('penyakit_ibu') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6 col-sm-12">
                  <label for="dokumen" class="kuning"><b>*catatan : format file yang di upload harus scan pdf (8 dokumen yang harus dilampirkan lihat dicontoh) dan ukuran maskimal file 2 mb</b></label>
                  <input type="file" class="form-control @error('dokumen') is-invalid @enderror" placeholder="Upload Dokumen" name="dokumen" required="" value="{{ old('dokumen') }}">
                  @error('dokumen') <div class="h4 kuning">{{$message}}</div> @enderror
                </div>
              </div><hr>

              <div class="form-group row">
                <div class="col text-center">
                  <button type="submit" class="btn btn-info btn-user btn-lg" value="submit">
                    &nbsp; &nbsp; &nbsp; &nbsp;
                   <i class="fa fa-paper-plane kuning"></i> &nbsp; 
                   DAFTAR &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>       
    @include('user.includes.script')
  </body>
</html>