<header class="site-header">
    <nav class="navbar" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="logo">Laravel Basics</a>

        <ul class="nav-links">
            <li><a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a></li>
            <li><a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>About</a></li>
            <li><a href="{{ route('courses') }}" @if (request()->routeIs('courses')) aria-current="page" @endif>Courses</a></li>
            <li><a href="{{ route('contact.show') }}" @if (request()->routeIs('contact.*')) aria-current="page" @endif>Contact</a></li>
                        <li><a href="{{ route('articles.index') }}" @if (request()->routeIs('articles.*')) aria-current="page" @endif>Articles</a></li>
                                    <li><a href="{{ route('db.demo') }}" @if (request()->routeIs('db.demo')) aria-current="page" @endif>DB Demo</a></li>
                                                <li><a href="{{ route('posts.index') }}" @if (request()->routeIs('posts.*')) aria-current="page" @endif>Blog</a></li>
                                                            @guest
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
                            <li><a href="{{ route('jobs.index') }}" @if (request()->routeIs('jobs.index', 'jobs.show')) aria-current="page" @endif>Jobs</a></li>
            @endguest

            @auth
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="nav-form">
                        @csrf
                        <button type="submit" class="nav-logout">Logout ({{ Auth::user()->name }})</button>
                    </form>
                </li>
                            <li><a href="{{ route('api.demo') }}" @if (request()->routeIs('api.demo')) aria-current="page" @endif>API Demo</a></li>
                                        <li><a href="{{ route('jobs.mine') }}" @if (request()->routeIs('jobs.mine')) aria-current="page" @endif>My Jobs</a></li>
                <li><a href="{{ route('applications.index') }}" @if (request()->routeIs('applications.index')) aria-current="page" @endif>Applied</a></li>                          
            @endauth
        </ul>

        <button id="themeBtn" type="button">Change Theme</button>
    </nav>
</header>