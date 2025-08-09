    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('administrator')}}">
        <div class="sidebar-brand-icon">
          <i class="fas fa-university"></i>
        </div>
        <div class="sidebar-brand-text mx-3">AL-MANAR</div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item @yield('dashboard')">
        <a class="nav-link" href="{{route('administrator')}}">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading karyawan Master-->
      <div class="sidebar-heading">
        Master
      </div>

      <!-- Nav Item - Slider -->
      <li class="nav-item @yield('slider')">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse0" aria-expanded="true" aria-controls="collapse0">
          <i class="fas fa-fw fa-images"></i>
          <span>Slider</span>
        </a>
        <div id="collapse0" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Slider:</h6>
            <a class="collapse-item" href="{{route('admin-slider.create')}}">Tambah Slider</a>
            <a class="collapse-item" href="{{route('admin-slider.index')}}">Data Slider</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Nav Item - Guru -->
      <li class="nav-item @yield('guru')">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse" aria-expanded="true" aria-controls="collapse">
          <i class="fas fa-fw fa-users"></i>
          <span>Guru</span>
        </a>
        <div id="collapse" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Guru:</h6>
            <a class="collapse-item" href="{{route('admin-guru.create')}}">Tambah Guru</a>
            <a class="collapse-item" href="{{route('admin-guru.index')}}">Data Guru</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Nav Item - Kegiatan -->
      <li class="nav-item @yield('kegiatan')">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
          <i class="fas fa-fw fa-tasks"></i>
          <span>Kegiatan</span>
        </a>
        <div id="collapse2" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Kegiatan:</h6>
            <a class="collapse-item" href="{{route('admin-kegiatan.create')}}">Tambah Kegiatan</a>
            <a class="collapse-item" href="{{route('admin-kegiatan.index')}}">Data Kegiatan</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Nav Item - Ulasan -->
      <li class="nav-item @yield('ulasan')">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
          <i class="fas fa-fw fa-comments"></i>
          <span>Ulasan</span>
        </a>
        <div id="collapse3" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Ulasan:</h6>
            <a class="collapse-item" href="{{route('admin-ulasan.create')}}">Tambah Ulasan</a>
            <a class="collapse-item" href="{{route('admin-ulasan.index')}}">Data Ulasan</a>
          </div>
        </div>
      </li>
      
      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - profile -->
      <li class="nav-item @yield('formulir')">
        <a class="nav-link" href="{{route('admin-contohformulir.index')}}">
          <i class="fas fa-fw fa-book"></i>
          <span>Contoh Formulir</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Nav Item - Pendaftaran -->
      <li class="nav-item @yield('pendaftaran')">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse4" aria-expanded="true" aria-controls="collapse4">
          <i class="fas fa-fw fa-list"></i>
          <span>Pendaftaran</span>
        </a>
        <div id="collapse4" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Pendaftaran:</h6>
            <a class="collapse-item" href="{{ route('formulir-ppdb') }}" target="_blank">Tambah Pendaftaran</a>
            <a class="collapse-item" href="{{route('admin-pendaftaran.index')}}">Data Pendaftaran</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - profile -->
      <li class="nav-item @yield('profile')">
        <a class="nav-link" href="{{route('admin-profile.index')}}">
          <i class="fas fa-fw fa-image"></i>
          <span>Profile</span></a>
      </li>
      
      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
    </ul>