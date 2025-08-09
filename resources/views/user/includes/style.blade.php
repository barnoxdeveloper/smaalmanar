	<link rel="stylesheet" href="{{url('frontend/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{url('frontend/css/font-awesome.min.css')}}">
	<link rel="stylesheet" href="{{url('frontend/css/owl.carousel.min.css')}}">
	<link rel="stylesheet" href="{{url('frontend/css/owl.theme.default.min.css')}}">

	<!-- MAIN CSS -->
	<link rel="stylesheet" href="{{url('frontend/css/templatemo-style.css')}}">
	
	{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.3/moment.min.js"></script>

	<script>
	$("input").on("change", function() {
	    this.setAttribute(
	        "data-date",
	        moment(this.value, "YYYY-MM-DD")
	        .format( this.getAttribute("data-date-format") )
	    )
	}).trigger("change")
	</script> --}}

	<style>
	* {
	  box-sizing: border-box;
	}

	html {
	  scroll-behavior: smooth;
	}
	.text{
		font-family: Times New Roman;
		font-size: 22px;
		font-style: normal;
		font-variant: normal;
		font-weight: 200;
		line-height: 30px;
		text-align: justify;
	}

	.kepala{
		font-family: PT Serif;
		font-size: 18px;
		font-style: normal;
		font-variant: normal;
		font-weight: 200;
		line-height: 30px;
	}

	.title{
		font-family: Times New Roman;
		font-size: 24px;
		font-style: normal;
		font-variant: normal;
		font-weight: 200;
		line-height: 30px;
		text-align: justify;
	}

	.visi{
		list-style-type: none; 
		text-align: justify;
	}

	.info{
		color: #fff;
		font-family: PT Serif;
		font-size: 20px;
		font-style: normal;
		font-variant: normal;
		font-weight: 200;
		line-height: 30px;
		text-align: justify;
	}

	.zoom {
	  padding: 50px;
	  transition: transform .2s;
	  width: 100%;
	  height: 100%;
	  margin: 0 auto;
	}

	.zoom:hover {
	  -ms-transform: scale(1.5); /* IE 9 */
	  -webkit-transform: scale(1.5); /* Safari 3-8 */
	  transform: scale(1.5);
	}

	#myBtn {
	  display: none;
	  position: fixed;
	  bottom: 20px;
	  right: 30px;
	  z-index: 99;
	  font-size: 18px;
	  border: none;
	  outline: none;
	  background-color: grey;
	  color: white;
	  cursor: pointer;
	  padding: 15px;
	  border-radius: 4px;
	}

	#myBtn:hover {
	  background-color: #555;
	}

	/*input {
    position: relative;
    width: 150px; height: 20px;
    color: orange;
	}

	input:before {
	    position: absolute;
	    top: 3px; left: 3px;
	    content: attr(data-date);
	    display: inline-block;
	    color: orange;
	}

	input::-webkit-datetime-edit, input::-webkit-inner-spin-button, input::-webkit-clear-button {
	    display: none;
	}

	input::-webkit-calendar-picker-indicator {
	    position: absolute;
	    top: 16px;
	    right: 0;
	    color: orange;
	    opacity: 1;
	}*/
	</style>