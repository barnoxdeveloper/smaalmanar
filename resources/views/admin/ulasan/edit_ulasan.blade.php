@extends('admin_layout')
@section('title', 'Edit Ulasan')
@section('ulasan','active')
@section('admin_content')    

    <div class="container-fluid">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{route('admin-ulasan.index')}}">Data Ulasan</a></li>
          <li class="breadcrumb-item active"><a href="#">Edit Ulasan</a></li>
        </ol>

        <button class="btn btn-info" onclick="window.history.go(-1)"><i class="fa fa-arrow-left"></i> Back</button>
      </nav>

      {{-- notifikasi alert --}}
        @if ($errors->any())
          <div class="alert alert-danger m-2">
            @foreach($errors->all() as $error)
            <p><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{ $error }}</p>
            @endforeach
          </div>
        @endif

      <hr class="sidebar-divider">
      <div class="row">
        <div class="col-lg-10">
          <div class="p-1">
            {{-- form edit data --}}
            <form class="user" action="{{ route('admin-ulasan.update', encrypt($ulasan->id)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">
                  <label for="nama"><b>Nama</b></label>
                  <input type="text" class="form-control form-control-user @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') ? old('nama') : $ulasan->nama }}" placeholder="Nama" required=""/>
                  @error('nama') <div class="text-danger">{{$message}}</div> @enderror
                </div>

                <div class="col-sm-6">
                  <label for="jurusan"><b>Jurusan</b></label>
                  <input type="text" class="form-control form-control-user @error('jurusan') is-invalid @enderror" name="jurusan" value="{{ old('jurusan') ? old('jurusan') : $ulasan->jurusan }}" placeholder="Jurusan" required=""/>
                  @error('jurusan') <div class="text-danger">{{$message}}</div> @enderror
                </div>

              </div>

              <div class="form-group row">

                <div class="col-sm-6 mb-3 mb-sm-0">
                  <label for="deskripsi"><b>Deskripsi</b></label>
                  <input type="text" class="form-control form-control-user @error('deskripsi') is-invalid @enderror" name="deskripsi" value="{{ old('deskripsi') ? old('deskripsi') : $ulasan->deskripsi }}" placeholder="Deskripsi" required=""/>
                  @error('deskripsi') <div class="text-danger">{{$message}}</div> @enderror
                </div>

                <div class="col-sm-3">
                  <label for="rating"><b>Rating</b></label>
                  <select name="rating" required="" class="form-control @error('rating') is-invalid @enderror">
                    <option value="1" @if($ulasan
                      ->rating == old('rating','1')) selected="selected" @endif>1</option>
                    <option value="2" @if($ulasan
                      ->rating == old('rating','2')) selected="selected" @endif>2</option>
                      <option value="3" @if($ulasan
                      ->rating == old('rating','3')) selected="selected" @endif>3</option>
                    <option value="4" @if($ulasan
                      ->rating == old('rating','4')) selected="selected" @endif>4</option>
                      <option value="5" @if($ulasan
                      ->rating == old('rating','5')) selected="selected" @endif>5</option>
                  </select>
                  @error('rating') <div class="text-danger">{{$message}}</div> @enderror
                </div>
                
                <div class="col-sm-3">
                  <input type="hidden" class="form-control" name="gambar_old" value="{{$ulasan->image}}" readonly="" />
                  
                  <label for="image"><b>Gambar Lama : </b></label>
                  <a href="{{url('/assets/ulasan/'.$ulasan->image)}}" target="_blank">
                    <img src="{{url('/assets/ulasan/'.$ulasan->image)}}" alt="{{$ulasan->image}}" style="width:155px; height:145px; margin-bottom: 12px" />
                  </a>

                  <label for="image"><b>Gambar ( Format gambar : png, jpg, jpeg dan ukuran maksimal : 2 mb )</b></label>

                  <br>
                  <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" />
                  @error('image') <div class="text-danger">{{$message}}</div> @enderror
                </div>
              </div>

              <!-- Divider/garis -->
              <hr class="sidebar-divider">
              
              <button type="submit" class="btn btn-primary btn-user col-sm-6 mb-3 mb-sm-0">
              <i class="fas fa-fw fa-paper-plane"></i>
              Edit Data
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection