<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Manajemen Profil</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="{{ asset('template-dashboard') }}/assets/img/mikrotik.ico" type="image/x-icon"/>
    	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
	<script src="{{ asset('template-dashboard') }}/assets/js/plugin/webfont/webfont.min.js"></script>
    	<!-- Tambahkan di <head> atau layout master -->
    	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    	<!--	 jQuery -->
    	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    	<!-- Select2 -->
    	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{ asset('template-dashboard') }}/assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>

	<!-- CSS Files -->
	<link rel="stylesheet" href="{{ asset('template-dashboard') }}/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="{{ asset('template-dashboard') }}/assets/css/atlantis.min.css">
        <link rel="stylesheet" href="{{ asset('template-dashboard') }}/assets/css/custom.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<!-- <link rel="stylesheet" href="{{ asset('template-dashboard') }}/assets/css/demo.css"> -->
</head>
