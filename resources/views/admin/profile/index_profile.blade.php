@extends('admin_layout')
@section('title', 'Profile Sekolah')
@section('profile','active')
@section('admin_content')

	<div class="container-fluid">
    <nav aria-label="breadcrumb" class="d-none d-sm-block">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
        <li class="breadcrumb-item active"><a href="#">Data Profile</a></li>
      </ol>     
    </nav>

    <hr class="sidebar-divider">

    <div class="card shadow mb-4">
      <div class="card-header py-3">

        {{-- notifikasi alert --}}
        @if ($message = Session::get('success'))
          <div class="alert alert-success m-2">
            <p><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{ $message }}</p>
          </div>
        @endif

      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr class="text-center">
                  <th>#</th>
                  <th>Image</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody style="text-align: center;">
                @forelse($items as $item)
                <tr class="text-center">
                  <td>{{ $i++ }}</td>
                  <td>
                    <a href="{{url('/assets/profile/'.$item->image)}}" target="_blank">
                      <img src="{{url('/assets/profile/'.$item->image)}}" alt="{{$item->image}}" style="width: 120px; height: 120px;" />
                    </a>
                  </td>

                  <td>
                    {{-- btn edit --}}
                    <a href="{{ route('admin-profile.edit', encrypt($item->id)) }}" title="Edit" class="btn btn-warning"><i class="fas fa-fw fa-edit"></i></a> 
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="3" class="text-center"> Data Kosong</td>
                </tr>
              @endforelse
              </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('datatable-css')
<link href="{{url('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
@endpush

@push('datatable-js')
  <!-- Page level plugins datatables -->
  <script src="{{url('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{url('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <!-- Page level custom scripts datatables -->
  <script src="{{url('backend/js/demo/datatables-demo.js')}}"></script>
@endpush