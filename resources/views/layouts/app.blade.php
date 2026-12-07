<!doctype html>
<html lang="{{ $locale }}" data-theme="{{ $theme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · IDRI @else IDRI @endif</title>
    <meta name="description" content="@yield('description', __('idri.meta_description'))">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/idri.css') }}">
</head>
<body>
    <a class="skip" href="#main">{{ __('idri.skip') }}</a>

    <div class="draft-banner"><div class="container">{{ __('idri.draft_banner') }}</div></div>

    <header class="site-header">
        <div class="container">
            {{-- Left menu button: opens the drawer that lists every main section --}}
            <button type="button" id="menu-open" class="menu-btn" aria-expanded="false" aria-controls="drawer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                {{ __('idri.menu') }}
            </button>
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">ID</span>
                <span class="brand-name">IDRI</span>
            </a>
            <nav class="header-links" aria-label="Quick links">
                <a href="{{ route('projects.index') }}" @class(['active' => request()->routeIs('projects.*')])>{{ __('idri.nav_projects') }}</a>
                <a href="{{ route('furniture.index') }}" @class(['active' => request()->routeIs('furniture.*')])>{{ __('idri.nav_furniture') }}</a>
                <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>{{ __('idri.nav_contact') }}</a>
                <a href="{{ route('settings') }}" @class(['active' => request()->routeIs('settings')])>{{ __('idri.nav_settings') }}</a>
            </nav>
        </div>
    </header>

    <div id="scrim" class="scrim" hidden></div>
    <aside id="drawer" class="drawer" aria-label="{{ __('idri.menu') }}">
        <div class="drawer-head">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">ID</span>
                <span class="brand-name">IDRI</span>
            </a>
            <button type="button" id="menu-close" class="menu-btn">{{ __('idri.menu_close') }}</button>
        </div>
        <nav aria-label="{{ __('idri.menu') }}">
            @php($menuDepartments = \App\Models\Department::orderBy('sort_order')->get())
            <ul>
                <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>{{ __('idri.nav_home') }}</a></li>
                <li>
                    <a href="{{ route('home') }}#departments">{{ __('idri.nav_services') }}</a>
                    <ul>
                        @foreach ($menuDepartments as $menuDepartment)
                            <li><a href="{{ route('departments.show', $menuDepartment) }}">{{ $menuDepartment->tr('name') }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ route('projects.index') }}" @class(['active' => request()->routeIs('projects.*')])>{{ __('idri.nav_projects') }}</a></li>
                <li><a href="{{ route('furniture.index') }}" @class(['active' => request()->routeIs('furniture.*')])>{{ __('idri.nav_furniture') }}</a></li>
                <li><a href="{{ route('careers') }}" @class(['active' => request()->routeIs('careers')])>{{ __('idri.nav_careers') }}</a></li>
                <li><a href="{{ route('tenders') }}" @class(['active' => request()->routeIs('tenders')])>{{ __('idri.nav_tenders') }}</a></li>
                <li><a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>{{ __('idri.nav_about') }}</a></li>
                <li><a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>{{ __('idri.nav_contact') }}</a></li>
                <li><a href="{{ route('settings') }}" @class(['active' => request()->routeIs('settings')])>{{ __('idri.nav_settings') }}</a></li>
            </ul>
            <hr>
            <ul>
                @auth
                    @if (in_array(auth()->user()->role, ['super_admin', 'department_manager'], true))
                        <li><a href="{{ route('admin.dashboard') }}">{{ __('idri.nav_admin') }}</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="linklike">{{ __('idri.nav_logout') }}</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">{{ __('idri.nav_login') }}</a></li>
                @endauth
            </ul>
        </nav>
    </aside>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <strong>IDRI · {{ __('idri.tagline') }}</strong>
            <span>{{ __('idri.footer_draft') }}</span>
        </div>
    </footer>

    <script src="{{ asset('js/idri.js') }}" defer></script>
</body>
</html>
