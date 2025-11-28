@include('templates.header')
<script>
function clickhamburguesa() {
	const $nav = $('#app-navbar-collapse');
	if ($nav.css('display') === 'inline') {
		$nav.css('display', 'none');
	} else {
		$nav.css('display', 'inline');
	}
}
</script>
<style>
.bodyApp {
	background-color: #fff !important;
}
.wcptitulo {
	height: 50px;
	margin-bottom: 20px;
	float: left;
}
.wcptitulo h5 {
	margin-bottom: 2px;
	margin-top: 1px;
	padding-top: 5px;
}
</style>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.38.0/css/tempusdominus-bootstrap-4.min.css" crossorigin="anonymous" />
</head>
<body class="bodyApp">
	@include('templates.google_GTM_body')
	<div id="app">
		<nav class="navbar navbar-default navbar-static-top *topbackimagen" style="border-top: solid 4px #152663; background: #ffcf17; padding-bottom:4px;">
			@include('templates.nav_header')
		</nav>
		@yield('content')
	</div>
	@include('templates.footer')

	<script src="{{ asset('js/app.js') }}"></script>

	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfE61ZK0s1d5zF8P6cX5OGucs5pHEi3k5kqX5z7RP" crossorigin="anonymous"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.38.0/js/tempusdominus-bootstrap-4.min.js" crossorigin="anonymous"></script>
	@stack('scripts')
</body>
</html>
