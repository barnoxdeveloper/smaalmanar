@extends('admin_layout')
@section('title','Admin Dashboard')
@section('dashboard','active')
@section('admin_content')    
  <!-- Begin Page Content -->
  <div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>
    <hr class="sidebar-divider">
    <!-- Content Row-->
    <div class="row">

      <!-- Earnings (Monthly) Card Example -->
      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-slider.index')}}">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Data Slider</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $slider }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-images fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-slider.create')}}">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tambah Slider</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-plus fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <hr class="sidebar-divider">

    <div class="row">
      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-guru.index')}}">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Data Guru</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $guru }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-users fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-guru.create')}}">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tambah Guru</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-plus fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <hr class="sidebar-divider">

    <div class="row">
      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-kegiatan.index')}}">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Data Kegiatan</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kegiatan }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-tasks fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-kegiatan.create')}}">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tambah Kegiatan</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-plus fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <hr class="sidebar-divider">

    <div class="row">
      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-ulasan.index')}}">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Data Ulasan</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $ulasan }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-money fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-ulasan.create')}}">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tambah Ulasan</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-plus fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <hr class="sidebar-divider">

    <div class="row">
      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-pendaftaran.index')}}">
          <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pendaftaran Sudah Dibaca</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendaftaran_dibaca }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-check fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-xl-6 col-md-6 mb-4">
        <a href="{{route('admin-pendaftaran.index')}}">
          <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
              <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                  <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pendaftaran Belum Dibaca</div>
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendaftaran_belum }}</div>
                </div>
                <div class="col-auto">
                  <i class="fas fa-minus fa-2x text-gray-300"></i>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

  </div>
  <!-- /.container-fluid -->
@endsection
