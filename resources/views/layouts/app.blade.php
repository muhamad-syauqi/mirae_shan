<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'WOInvite')</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
@include('partials.styles')
@stack('head')
</head>
<body>
<div class="shell">
  <aside class="side">
    <a class="logo" href="{{ route('dashboard') }}">W</a>
    <h6>MAIN MENU</h6>
    <a class="nav {{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">@include('partials.icon', ['n' => 'dash']) Dashboard</a>
    <a class="nav {{ request()->routeIs('invitations.*') || request()->routeIs('guests.*') ? 'on' : '' }}" href="{{ route('invitations.index') }}">@include('partials.icon', ['n' => 'mail']) Undangan Saya</a>
    <h6>ACCOUNT</h6>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="nav">@include('partials.icon', ['n' => 'out']) Log Out</button></form>
  </aside>
  <div class="main">
    <div class="head">
      <div><h1>@yield('page', 'Dashboard')</h1>@hasSection('sub')<div class="sub">@yield('sub')</div>@endif</div>
      <div class="acct"><span class="avatar">@include('partials.icon', ['n' => 'user'])</span> {{ \Illuminate\Support\Facades\Auth::user()->name }}</div>
    </div>
    <div class="wrap">
      @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
      @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
      @yield('content')
    </div>
  </div>
</div>
@stack('scripts')
</body>
</html>