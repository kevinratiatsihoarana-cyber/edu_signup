<!DOCTYPE html>
<html lang="en">

<head>
	
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edumin - Bootstrap Admin Dashboard </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link rel="stylesheet" href="{{asset('backend/vendor/jqvmap/css/jqvmap.min.css')}}">
	<link rel="stylesheet" href="{{asset('backend/vendor/chartist/css/chartist.min.css')}}">
	<!-- Summernote -->
    <link href="{{asset('backend/vendor/summernote/summernote.css')}}" rel="stylesheet">
	<link rel="stylesheet" href="{{asset('backend/vendor/bootstrap-select/dist/css/bootstrap-select.min.css')}}">
    <link rel="stylesheet" href="{{asset('backend/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('backend/css/skin-3.css')}}">
    <link href="{{asset('backend/vendor/datatables/css/jquery.dataTables.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('backend/css/style.css')}}">
     <link rel="stylesheet" href="{{asset('backend/css/message/toastr.css')}}">




</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
        	@include('admin.body.header')
            @include('admin.body.sidebar')
            @yield('admin')
    </div>




    <script src="{{asset('backend/vendor/global/global.min.js')}}"></script>
	<script src="{{asset('backend/vendor/bootstrap-select/dist/js/bootstrap-select.min.js')}}"></script>
    <script src="{{asset('backend/js/custom.min.js')}}"></script>
    <script src="{{asset('backend/js/dlabnav-init.js')}}"></script>	
	
	<!-- Chart sparkline plugin files -->
    <script src="{{asset('backend/vendor/jquery-sparkline/jquery.sparkline.min.js')}}"></script>
	<script src="{{asset('backend/js/plugins-init/sparkline-init.js')}}"></script>
	
	<!-- Chart Morris plugin files -->
    <script src="{{asset('backend/vendor/raphael/raphael.min.js')}}"></script>
    <script src="{{asset('backend/vendor/morris/morris.min.js')}}"></script> 
	
    <!-- Init file -->
    <script src="{{asset('backend/js/plugins-init/widgets-script-init.js')}}"></script>
	
	<!-- Demo scripts -->
    <script src="{{asset('backend/js/dashboard/dashboard.js')}}"></script>
	
	<!-- Summernote -->
    <script src="{{asset('backend/vendor/summernote/js/summernote.min.js')}}"></script>
    <!-- Summernote init -->
    <script src="{{asset('backend/js/plugins-init/summernote-init.js')}}"></script>
	
	<!-- Svganimation scripts -->
    <script src="{{asset('backend/vendor/svganimation/vivus.min.js')}}"></script>
    <script src="{{asset('backend/vendor/svganimation/svg.animation.js')}}"></script>
    <script src="{{asset('backend/js/styleSwitcher.js')}}"></script>
        <script src="{{asset('backend/vendor/datatables/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('backend/js/plugins-init/datatables.init.js')}}"></script>
    <script src="{{asset('backend/js/toastr.js')}}"></script>
   
    <script>
 @if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
    toastr.info(" {{ Session::get('message') }} ");
    break;

    case 'success':
    toastr.success(" {{ Session::get('message') }} ");
    break;

    case 'warning':
    toastr.warning(" {{ Session::get('message') }} ");
    break;

    case 'error':
    toastr.error(" {{ Session::get('message') }} ");
    break; 
 }
 @endif 
</script>
<script type='text/javascript'>
  $(document).ready(function(){
    $('#Image').change(function(e){
      var reader=new FileReader();
      reader.onload=function(e){
        $('#showImage').attr('src',e.target.result);
      }
      reader.readAsDataURL(e.target.files['0']);
    }); 

  });
</script>

    </body>
		
