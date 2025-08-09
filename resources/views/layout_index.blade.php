<!DOCTYPE html>
<html lang="en">
     <head>
          <title>SMA AL-MANAR CIBARUSAH</title>
          <meta charset="UTF-8">
          <meta http-equiv="X-UA-Compatible" content="IE=Edge">
          <meta name="description" content="">
          <meta name="keywords" content="">
          <meta name="author" content="">
          <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
          <link rel="shortcut icon" href="{{url('backend/img/logo-al-manar.png')}}">
          @include('user.includes.style')
          <!--<script> window.location="http://smaalmanarcibarusah.sch.id/suspend.html/" </script>-->
     </head>

     <body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">

          <button onclick="topFunction()" id="myBtn" title="Go to top"><i class="fa fa-arrow-up"></i></button>

          <!-- PRE LOADER -->
          <section class="preloader">
               <div class="spinner">
                    <span class="spinner-rotate"></span>
               </div>
          </section>


          @include('user.includes.header')

          @yield('content')
          
          @include('user.includes.footer')


          @include('user.includes.script')

     </body>
</html>