<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'WOInvite')</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
@include('partials.styles')
<style>
  .box {
    max-width: 420px;
    margin: 8vh auto;
    padding: 0 16px;
  }

  .box .logo {
    margin: 0 auto 20px;
  }
</style>
</head>
<body>
<div class="box">
  <a class="logo" href="{{ url('/') }}">W</a>
  @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <div class="card"><div class="cb">@yield('content')</div></div>
</div>
</body>
</html>