@extends('admin_layout')
@section('title', 'Edit Contoh Formulir PPDB')
@section('formulir','active')
@section('admin_content')    

    <div class="container-fluid">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{route('admin-contohformulir.index')}}">Data Contoh Formulir</a></li>
          <li class="breadcrumb-item active"><a href="#">Edit Contoh Formulir</a></li>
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
            <form class="user" action="{{ route('admin-contohformulir.update', encrypt($formulir->id)) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="form-group row">
                
                <div class="col-sm-6 mb-3 mb-sm-0">
                  <input type="hidden" class="form-control" name="dokumen_old" value="{{$formulir->dokumen}}" readonly="" />
                  
                  <label for="dokumen"><b>Formulir Lama : </b></label>
                    <a href="{{url('/assets/formulir/'.$formulir->dokumen)}}" target="_blank">{{ $formulir->dokumen }}
                    </a>

                  <label for="dokumen"><b>Formulir ( Format formulir : pdf dan ukuran maksimal : 2 mb )</b></label>

                  <br>
                  <input type="file" class="form-control @error('dokumen') is-invalid @enderror" name="dokumen" />
                  @error('dokumen') <div class="text-danger">{{$message}}</div> @enderror
                </div>
              </div>

              <!-- Divider/garis -->
              <hr class="sidebar-divider">
              
              <button type="submit" class="btn btn-primary btn-user col-sm-6 mb-3 mb-sm-0">
              <i class="fas fa-fw fa-paper-plane"></i>
              Edit Contoh Formulir
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
@endsection