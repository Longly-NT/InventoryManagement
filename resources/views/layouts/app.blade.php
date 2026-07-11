<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Stockly') · Inventory</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <aside class="sidebar" id="sidebar">
        <div class="logo"><b>S</b><span><strong>Stockly</strong><small>Management System</small></span></div>
        <nav><label>MAIN</label>
            @php $links = [['dashboard', 'Dashboard', '▦'], ['products.index', 'Product', '◇'], ['stock.index', 'Stock Management', '▱'], ['suppliers.index', 'Supplier', '◎']]; @endphp
            @foreach($links as $l)<a href="{{ route($l[0]) }}"
            class="{{ request()->routeIs($l[0]) ? 'active' : '' }}"><i>{{ $l[2] }}</i><span>{{ $l[1] }}</span><b>›</b></a>@endforeach
            <label>REPORTS</label><a href="{{ route('tracking') }}"
                class="{{ request()->routeIs('tracking') ? 'active' : '' }}"><i>◫</i><span>Tracking &
                    History</span><b>›</b></a>
        </nav>
        <footer><a href="{{ route('settings') }}"
                class="{{ request()->routeIs('settings') ? 'active' : '' }}"><i>⚙</i><span>Settings</span><b>›</b></a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button><i>↪</i><span>Logout</span></button></form>
        </footer>
    </aside>
    <main class="workspace">
        <header class="topbar"><button class="hamburger"
                onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <form class="search" action="{{ url()->current() }}"><span>⌕</span><input name="search"
                    value="{{ request('search') }}" placeholder="Search"></form><a class="profile"
                href="{{ route('settings') }}"><span
                    class="avatar">{{ strtoupper(substr($admin->admin_name ?? 'A', 0, 2)) }}</span><span><b>{{ $admin->admin_name ?? 'Admin' }}</b><small>Admin</small></span><i>⌄</i></a>
        </header>
        <section class="content">
            @if(session('success'))
            <div class="alert success">✓ {{ session('success') }}</div>@endif @if(session('error'))
            <div class="alert error">! {{ session('error') }}</div>@endif @if($errors->any())
                <div class="alert error"><b>Please correct the following:</b>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>@endif
            @yield('content')
        </section>
    </main>
    <script src="{{ asset('js/app.js') }}"></script>@stack('scripts')
</body>

</html>