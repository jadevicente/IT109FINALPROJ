<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
            <div class="brand">
            <img src="{{ asset('images/logos/BugsayNotes.png') }}" alt="Logo" class="logo" width="300">
            <p class="brand-text">Share. Learn. Succeed</p>
            <span class="admin-badge">Admin Mode</span>
        </div>

        <nav class="menu">
             <a href="{{ route('admin.dashboard') }}" 
                class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
             </a>

            <a href="{{ route('admin.moderation') }}" 
                class="menu-item {{ request()->routeIs('admin.moderation') ? 'active' : '' }}">
                <i class="fa-solid fa-file-pen"></i>
                Content Moderation
            </a>

            <a href="{{ route('admin.analytics') }}" 
                class="menu-item {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                Analytics
            </a>
        </nav>

        <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">⬅ Logout</button>
        </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <header class="topbar">
            <button class="close-button">✖</button>

            <div class="top-right">
                <span class="bell">🔔</span>
                <div class="profile-circle">
                    {{ strtoupper(substr(auth('admin')->user()->name, 0, 2)) }}
                </div>
            </div>
        </header>

        <section class="content-area">
            @yield('content')
        </section>
    </main>

</div>

</body>
</html>
