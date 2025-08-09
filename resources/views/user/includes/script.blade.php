	<!-- SCRIPTS -->
	<script src="{{url('frontend/js/jquery.js')}}"></script>
	<script src="{{url('frontend/js/bootstrap.min.js')}}"></script>
	<script src="{{url('frontend/js/owl.carousel.min.js')}}"></script>
	<script src="{{url('frontend/js/smoothscroll.js')}}"></script>
	<script src="{{url('frontend/js/custom.js')}}"></script>
	<script>
		//Get the button
		var mybutton = document.getElementById("myBtn");

		// When the user scrolls down 20px from the top of the document, show the button
		window.onscroll = function() {scrollFunction()};

		function scrollFunction() {
		  if (document.body.scrollTop > 80 || document.documentElement.scrollTop > 80) {
		    mybutton.style.display = "block";
		  } else {
		    mybutton.style.display = "none";
		  }
		}

		// When the user clicks on the button, scroll to the top of the document
		function topFunction() {
		  document.body.scrollTop = 0;
		  document.documentElement.scrollTop = 0;
		}
	</script>