@extends('admin_layout')
@section('title', 'List Pendaftaran')
@section('pendaftaran', 'active')
@section('admin_content')

    <div class="container-fluid">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{route('administrator')}}">Dashboard</a></li>
          <li class="breadcrumb-item active"><a href="#">Data Pendaftaran</a></li>
        </ol>
      </nav>
      <hr class="sidebar-divider">
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary" align="right"><a href="{{ route('formulir-ppdb') }}" target="_blank">+ Tambah Pendaftaran</a></h6>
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
                  <th>ID Pendaftaran</th>
                  <th>Tanggal</th>
                  <th>Nama</th>
                  <th>No Telepon</th>
                  <th>Dokumen</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody style="text-align: center;">
                @forelse($items as $item)
                <tr class="text-center">
                  <td>{{ $i++ }}</td>
                  <td>{{ $item->id_pendaftaran }}</td>
                  <td>{{ date("d-m-Y H:i:s", strtotime($item->created_at)) }}</td>
                  <td>{{ $item->nama }}</td>
                  <td><a href="tel:{{ $item->no_telepon }}">{{ $item->no_telepon }}</a></td>
                  <td>
                    <a href="{{url('/assets/pendaftaran/'. $item->dokumen)}}" target="_blank">{{ $item->dokumen }}</a>
                  </td>
                  <td>
                    @if( $item->status == 'DIBACA' )
                      <a href="#" data-name="status" class="status" data-type="select" data-pk="{{ $item->id }}" data-url="/api/admin-pendaftaran/{{ $item->id }}/change-status" data-title="Change Status">          
                      <p>DIBACA</p>
                      </a>
                    @else
                      <a href="#" data-name="status" class="status" data-type="select" data-pk="{{ $item->id }}" data-url="/api/admin-pendaftaran/{{ $item->id }}/change-status" data-title="Change Status">
                        <p>BELUM-DIBACA</p>
                      </a>
                    @endif
                  </td>
                  <td>
                    <form action="{{ route('admin-pendaftaran.destroy', encrypt($item->id)) }}" method="POST">
                      @csrf
                      @method('DELETE')

                      {{-- btn print --}}
                      <a href="{{ route('admin-print-pendaftaran', encrypt($item->id)) }}" target="_blank" title="Print" class="btn btn-success"><i class="fas fa-fw fa-print"></i></a>

                      {{-- btn show --}}
                      <a href="{{ route('admin-pendaftaran.show', encrypt($item->id)) }}" title="Show" class="btn btn-info"><i class="fas fa-fw fa-eye"></i></a>
                      
                      {{-- btn delete --}}
                      <button type="submit" onclick="return confirm('Data yang sudah di hapus tidak bisa di kembalikan!!. Apakah anda yakin?')" title="hapus" class="btn btn-danger"><i class="fas fa-fw fa-trash"></i></button>
                    </form> 
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center"> Data Kosong</td>
                </tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('editable-css')
<link href="{{url('backend/editable/css/bootstrap-editable.css')}}" rel="stylesheet">
@endpush

@push('datatable-css')
<link href="{{url('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
@endpush

@push('editable-js')
<script src="{{url('backend/editable/js/bootstrap-editable.min.js')}}"></script>

  <script>
    $.fn.editable.defaults.mode = 'inline';
    $(document).ready(function() {
      $('.status').editable({
        source: [
          {value: "DIBACA", text: "DIBACA"},
          {value: "BELUM-DIBACA", text: "BELUM-DIBACA"}
        ]
      });
    });
  </script>
@endpush

@push('datatable-js')
  <!-- Page level plugins datatables -->
  <script src="{{url('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{url('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <!-- Page level custom scripts datatables -->
  <script src="{{url('backend/js/demo/datatables-demo.js')}}"></script>
@endpush