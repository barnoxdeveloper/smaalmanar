  <!-- Bootstrap core JavaScript-->
  <script src="{{url('backend/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{url('backend/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

  {{-- stack editable --}}
  @stack('editable-js')
  
  {{-- stack modal --}}
  @stack('modal')
  <!-- Core plugin JavaScript-->
  <script src="{{url('backend/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

  <!-- Custom scripts for all pages-->
  <script src="{{url('backend/js/sb-admin-2.min.js')}}"></script>
  
  {{-- stack password hidden and show --}}
  @stack('password')
  
  {{-- stack datatables --}}
  @stack('datatable-js')
  @stack('sum')