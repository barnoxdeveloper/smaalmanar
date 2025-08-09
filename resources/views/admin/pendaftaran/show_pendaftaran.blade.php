@extends('admin_layout')
@section('title', 'Show Pendaftaran')
@section('pendaftaran', 'active')
@section('admin_content')

<!-- Begin Page Content -->
  <div class="container-fluid">
    <nav aria-label="breadcrumb" class="d-none d-sm-block">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('administrator') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin-pendaftaran.index') }}">Data Pendaftaran</a></li>
        <li class="breadcrumb-item active"><a href="#">Detail Pendaftaran</a></li>
      </ol>

      <button class="btn btn-info" onclick="window.history.go(-1)"><i class="fa fa-arrow-left"></i> Back</button>
    </nav>

    <hr class="sidebar-divider">
    
    <div class="row mt-3">
      <div class="col-lg-6">
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
          </div>
          <div class="card-body">
            <pre>ID Pendaftaran : {{$pendaftaran->id_pendaftaran}}</pre>
            <pre>Nama           : {{$pendaftaran->nama}}</pre>
            <pre>Jenis Kelamin  : {{$pendaftaran->jenis_kelamin}}</pre>
            <pre>Nomor Telepon  :<a href="tel:{{$pendaftaran->no_telepon}}"> {{$pendaftaran->no_telepon}}</a></pre>
          </div>
        </div>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
          </div>
          <div class="card-body">
            <pre>Riwayat Penyakit : {{$pendaftaran->riwayat_penyakit}}</pre>
            <pre>Tempat Lahir     : {{$pendaftaran->tempat_lahir}}</pre>
            <pre>Tanggal Lahir    : {{$pendaftaran->tanggal_lahir}}</pre>
            <pre>Tinggi Badan     : {{$pendaftaran->tinggi_badan}} cm</pre>
            <pre>Berat Badan      : {{$pendaftaran->berat_badan}} kg</pre>
          </div>
        </div>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
          </div>
          <div class="card-body">
            <pre>Asal Sekolah           : {{$pendaftaran->sekolah_asal}}</pre>
            <pre>Alamat                 : {!! nl2br($pendaftaran->alamat) !!}</pre>
            <pre>Agama                  : {{$pendaftaran->agama}}</pre>
            <pre>Jarak Rumah ke Sekolah : {{$pendaftaran->jarak_rumah_sekolah}} km</pre>
          </div>
        </div>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
          </div>
          <div class="card-body">
            <pre>Nama Ayah        : {{$pendaftaran->nama_ayah}}</pre>
            <pre>Pekerjaan Ayah   : {{$pendaftaran->pekerjaan_ayah}}</pre>
            <pre>Penghasilan Ayah : {{$pendaftaran->penghasilan_ayah}}</pre>
            <pre>Penyakit Ayah    : {{$pendaftaran->penyakit_ayah}}</pre>
          </div>
        </div>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
          </div>
          <div class="card-body">
            <pre>Nama Ibu        : {{$pendaftaran->nama_ibu}}</pre>
            <pre>Pekerjaan Ibu   : {{$pendaftaran->pekerjaan_ibu}}</pre>
            <pre>Penghasilan Ibu : {{$pendaftaran->penghasilan_ibu}}</pre>
            <pre>Penyakit Ibu    : {{$pendaftaran->penyakit_ibu}}</pre>
          </div>
        </div>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pendaftaran</h6>
          </div>
          <div class="card-body">
            <pre>Dokumen  : <a href="{{url('/assets/pendaftaran/'. $pendaftaran->dokumen)}}" target="_blank">{{ $pendaftaran->dokumen }}</a></pre>
            <pre>Status   : @if( $pendaftaran->status== 'DIBACA' )<span class="btn btn-success">DIBACA</span>@else<span class="btn btn-danger">BELUM-DIBACA</span>
              @endif
            </pre>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!-- /.container-fluid -->
@endsection