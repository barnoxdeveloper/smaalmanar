@extends('admin_layout')
@section('title', 'Tambah Kegiatan')
@section('kegiatan','active')
@section('admin_content')

    <div class="container-fluid">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{route('admin-kegiatan.index')}}">Data Kegiatan</a></li>
          <li class="breadcrumb-item active"><a href="#">Tambah Kegiatan</a></li>
        </ol>

        <button class="btn btn-info" onclick="window.history.go(-1)"><i class="fa fa-arrow-left"></i> Back</button>
      </nav>

      <hr class="sidebar-divider">
      <div class="row">
        <div class="col">
          <div class="p-1">
            {{-- form input new data --}}
            <form class="user" action="{{ route('admin-kegiatan.store') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">

                  <label for="nama_kegiatan"><b>Nama Kegiatan</b></label>
                  <input type="text" class="form-control form-control-user @error('nama_kegiatan') is-invalid @enderror" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" placeholder="Nama Kegiatan" required=""/>
                  @error('nama_kegiatan') <div class="text-danger">{{$message}}</div> @enderror
                </div>

                <div class="col-sm-6">
                  <label for="deskripsi"><b>Deskripsi</b></label>
                  <input type="text" class="form-control form-control-user @error('deskripsi') is-invalid @enderror" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi" required=""/>
                  @error('deskripsi') <div class="text-danger">{{$message}}</div> @enderror
                </div>
              </div>

              <hr class="sidebar-divider">
              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">
                  <label for="nama_ketua"><b>Nama Ketua</b></label>
                  <input type="text" class="form-control form-control-user @error('nama_ketua') is-invalid @enderror" name="nama_ketua" value="{{ old('nama_ketua') }}" placeholder="Nama Ketua" required=""/>
                  @error('nama_ketua') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              {{-- image kegiatan --}}
                <div class="col-sm-6">
                  <label for="image"><b>Gambar ( Format gambar : png, jpg, jpeg dan max : 2 mb)</b></label>
                  <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" required="" />
                  @error('image') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              </div>
              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">
                  <label for="date"><b>Tanggal</b></label>
                  <input type="datetime-local" class="form-control form-control-user @error('date') is-invalid @enderror" name="date" value="{{ old('date') }}" placeholder="Tanggal" required=""/>
                  @error('date') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              </div>

              <!-- Divider/garis -->
              <hr class="sidebar-divider">

              <div class="row justify-content-center">
                <div class="col-6">
                    <button type="submit" class="btn btn-primary btn-user col-sm-12 mb-3 mb-sm-0">
                        <i class="fas fa-fw fa-paper-plane"></i>
                        Tambah Kegiatan
                    </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection
