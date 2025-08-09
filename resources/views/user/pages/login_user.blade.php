<!DOCTYPE html>
  <html>
    <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <!-- Meta, title, CSS, favicons, etc. -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>SMA AL-MANAR CIBARUSAH</title>
      <link href="{{url('frontend/css/sb-admin-2.min.css')}}" rel="stylesheet">
      <link href="{{url('frontend/css/admin_login.css')}}" rel="stylesheet">
      <link rel="shortcut icon" href="{{URL::to('frontend/img/bet.png')}}">
      
    </head>
  <body>
    <div class="wrapper fadeInDown">
      <div id="formContent">
        <!-- Tabs Titles -->
        
        <!-- Icon -->
        <div class="fadeIn first">
          <img src="{{URL::to('frontend/images/bet.png')}}" alt="AL-MANAR" class="img-circle profile_img mt-3" style="height: 170px; width: 170px;">
          @if ($a = Session::get('notif'))
              <div class="alert alert-danger m-2">
                  <p><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{ $a }}</p>
              </div>
          @endif
          <h5 class="m-0 mt-3 font-weight-bold text-primary" align="center"><b>SMA AL-MANAR CIBARUSAH</b></h5>
        </div>

        <!-- Login Form -->
        <form action="{{url('/user-login-check')}}" method="POST">
          @csrf
          <input type="text" id="login" class="fadeIn second @error('username') is-invalid @enderror" name="username" placeholder="username" required="">
          @error('username') <div class="text-danger">{{$message}}</div> @enderror

          <input type="password" id="password" class="fadeIn third @error('password') is-invalid @enderror" name="password" placeholder="Password" required="">
          @error('password') <div class="text-danger">{{$message}}</div> @enderror

          <input type="submit" class="fadeIn fourth" value="Log In">
        </form>
       <div id="formFooter">
          Copyright &copy; <a href="https://smaalmanarcibarusah.sch.id" target="_blank">SMA AL-MANAR CIBARUSAH</a> 2020
        </div>
      </div>
    </div>
    <!-- Bootstrap core JavaScript-->
    <script src="{{url('frontend/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{url('frontend/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{url('frontend/vendor/jquery-easing/jquery.easing.min.js')}}"></script>
  </body>
</html>