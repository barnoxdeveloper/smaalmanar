@extends('admin_layout')
@section('title', 'Tambah Slider')
@section('slider','active')
@section('admin_content')    

    <div class="container-fluid">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{route('admin-slider.index')}}">Data Slider</a></li>
          <li class="breadcrumb-item active"><a href="#">Tambah Slider</a></li>
        </ol>

        <button class="btn btn-info" onclick="window.history.go(-1)"><i class="fa fa-arrow-left"></i> Back</button>
      </nav>

      <hr class="sidebar-divider">
      <div class="row">
        <div class="col-lg-10">
          <div class="p-1">
            {{-- form input new data --}}
            <form class="user" action="{{ route('admin-slider.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
          
              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">

                  <label for="title"><b>Title</b></label>
                  <input type="text" class="form-control form-control-user @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" placeholder="Title" required=""/>
                  @error('title') <div class="text-danger">{{$message}}</div> @enderror
                </div>

                <div class="col-sm-6">
                  <label for="deskripsi"><b>Deskripsi</b></label>
                  <input type="text" class="form-control form-control-user @error('deskripsi') is-invalid @enderror" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi" required=""/>
                  @error('deskripsi') <div class="text-danger">{{$message}}</div> @enderror
                </div>
              </div>

              <hr class="sidebar-divider">
              <div class="form-group row">
              {{-- image slider --}}
                <div class="col-sm-6 mb-3 mb-sm-0">
                  <label for="image"><b>Gambar ( Format gambar : png, jpg, jpeg dan max : 2 mb) dan width : 1920px x height : 1280px</b></label>
                  <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" required="" />
                  @error('image') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              </div>

              <!-- Divider/garis -->
              <hr class="sidebar-divider">

              <button type="submit" class="btn btn-primary btn-user col-sm-6 mb-3 mb-sm-0">
              <i class="fas fa-fw fa-paper-plane"></i>
              Tambah Slider
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection