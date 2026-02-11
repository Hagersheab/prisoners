<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'منظومة السجناء')</title>

  @stack('styles')
</head>
<body>
@include('partials.nave')
  <div>

    @yield('content')
  </div>
  @include('partials.footer')
</body>

</html>
