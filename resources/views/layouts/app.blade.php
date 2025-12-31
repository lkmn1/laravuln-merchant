<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Arsa Merchant')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="container">
    @yield('content')
  </div>
</body>
</html>
