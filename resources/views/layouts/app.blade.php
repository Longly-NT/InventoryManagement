<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventory Management')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php($adminImage = isset($admin) && $admin->profileImage ? 'data:'.$admin->profileImage->mime_type.';base64,'.$admin->profileImage->image_data : null)
<aside class="sidebar" id="sidebar">
    <div class="logo">
        <div class="logo-symbol"><span></span><span></span><span></span></div>
        <span><strong>Name</strong><small>Management System</small></span>
    </div>
    <nav>
        <label>MAIN</label>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg><span>Dashboard</span><b>›</b>
        </a>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M4 7l8-4 8 4-8 4zM4 7v10l8 4 8-4V7M12 11v10"/></svg><span>Product</span><b>›</b>
        </a>
        <a href="{{ route('stock.index') }}" class="{{ request()->routeIs('stock.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M4 6l8-4 8 4-8 4zM4 11l8 4 8-4M4 16l8 4 8-4"/></svg><span>Stock Management</span><b>›</b>
        </a>
        <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span>Supplier</span><b>›</b>
        </a>
        <label>REPORTS</label>
        <a href="{{ route('tracking') }}" class="{{ request()->routeIs('tracking') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M3 6l9-4 9 4-9 4zM3 6v12l9 4 4-2M12 10v12M17 13v7M14 16h6"/></svg><span>Tracking &amp; History</span><b>›</b>
        </a>
    </nav>
    <footer>
        <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1l2-1.5-2-3.4-2.4 1A8 8 0 0 0 15 6l-.3-2.6h-4L10.4 6A8 8 0 0 0 8 7.1l-2.4-1-2 3.4L5.6 11a7 7 0 0 0 0 2l-2 1.5 2 3.4 2.4-1A8 8 0 0 0 10 18l.3 2.6h4L15 18a8 8 0 0 0 1.5-1.1l2.4 1 2-3.4-2-1.5a7 7 0 0 0 .1-1z"/></svg><span>Settings</span><b>›</b>
        </a>
        <form action="{{ route('logout') }}" method="POST">@csrf
            <button><svg viewBox="0 0 24 24"><path d="M10 4H4v16h6M14 8l4 4-4 4M8 12h10"/></svg><span>Logout</span></button>
        </form>
    </footer>
</aside>

<main class="workspace">
    <header class="topbar">
        <button class="hamburger" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
        <form class="search" action="{{ url()->current() }}">
            <svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.8"/><path d="M16.5 16.5L22 22"/></svg>
            <input name="search" value="{{ request('search') }}" placeholder="Search">
        </form>
        <a class="profile" href="{{ route('settings') }}">
            @if($adminImage)
                <img class="topbar-avatar-image" src="{{ $adminImage }}" alt="{{ $admin->admin_name ?? 'Admin' }} profile photo">
            @else
                <span class="figma-avatar"><b>FAST</b><small>DELIVERY</small></span>
            @endif
            <span><b>{{ $admin->admin_name ?? 'Admin' }}</b><small>Admin</small></span>
            <svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5"/></svg>
        </a>
    </header>
    <section class="content">
        @if(session('success'))<div class="alert success">✓ {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert error">! {{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert error"><b>Please correct the following:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </section>
</main>
<div class="mobile-backdrop" onclick="document.getElementById('sidebar').classList.remove('open')"></div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
