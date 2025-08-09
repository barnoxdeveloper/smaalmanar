@extends('admin_layout')
@section('title', 'Tambah Ulasan')
@section('ulasan','active')
@section('admin_content')    

    <div class="container-fluid">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{route('admin-ulasan.index')}}">Data Ulasan</a></li>
          <li class="breadcrumb-item active"><a href="#">Tambah Ulasan</a></li>
        </ol>

        <button class="btn btn-info" onclick="window.history.go(-1)"><i class="fa fa-arrow-left"></i> Back</button>
      </nav>

      <hr class="sidebar-divider">
      <div class="row">
        <div class="col-lg-10">
          <div class="p-1">
            {{-- form input new data --}}
            <form class="user" action="{{ route('admin-ulasan.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
          
              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">

                  <label for="nama"><b>Nama</b></label>
                  <input type="text" class="form-control form-control-user @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" placeholder="Nama" required=""/>
                  @error('nama') <div class="text-danger">{{$message}}</div> @enderror
                </div>

                <div class="col-sm-6">
                  <label for="jurusan"><b>Jurusan</b></label>
                  <input type="text" class="form-control form-control-user @error('jurusan') is-invalid @enderror" name="jurusan" value="{{ old('jurusan') }}" placeholder="Jurusan" required=""/>
                  @error('jurusan') <div class="text-danger">{{$message}}</div> @enderror
                </div>
              </div>

              <hr class="sidebar-divider">

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="deskripsi"><b>Deskripsi</b></label>
                  <input type="text" class="form-control form-control-user @error('deskripsi') is-invalid @enderror" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi" required=""/>
                  @error('deskripsi') <div class="text-danger">{{$message}}</div> @enderror
                </div>

                <div class="col-sm-3 mb-3 mb-sm-0">
                  <label for="rating"><b>Rating ( Bintang )</b></label>
                  <select name="rating" required="" class="form-control @error('rating') is-invalid @enderror">
                    <option value="0">Pilih Rating</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                  @error('rating') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              {{-- image ulasan --}}
                <div class="col-sm-3">
                  <label for="image"><b>Gambar ( Format gambar : png, jpg, jpeg dan max : 2 mb)</b></label>
                  <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" required="" />
                  @error('image') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              </div>

              <!-- Divider/garis -->
              <hr class="sidebar-divider">

              <button type="submit" class="btn btn-primary btn-user col-sm-6 mb-3 mb-sm-0">
              <i class="fas fa-fw fa-paper-plane"></i>
              Tambah Ulasan
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection