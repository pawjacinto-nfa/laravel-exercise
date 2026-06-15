<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | My Portfolio</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
            background: #f4f7fb;
            line-height: 1.6;
        }

        .site-header {
            background: #ffffff;
            border-bottom: 1px solid #d8dee8;
        }

        .container {
            width: min(1040px, calc(100% - 32px));
            margin: 0 auto;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 72px;
        }

        .brand {
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .nav-links a {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 8px 14px;
            color: #334155;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ffffff;
            background: #be185d;
        }

        main {
            padding: 56px 0;
        }

        .page-panel {
            background: #ffffff;
            border: 1px solid #d8dee8;
            border-radius: 8px;
            padding: clamp(24px, 4vw, 44px);
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
        }

        h1 {
            margin: 0 0 16px;
            color: #0f172a;
            font-size: clamp(2rem, 5vw, 3.25rem);
            line-height: 1.1;
        }

        h2 {
            margin: 32px 0 12px;
            color: #0f172a;
            font-size: 1.35rem;
        }

        p {
            margin: 0 0 16px;
            max-width: 720px;
        }

        .lead {
            font-size: 1.12rem;
            color: #475569;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 24px;
        }

        .item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
            background: #fbfdff;
        }

        .item h3 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 1.05rem;
        }

        .item p,
        .item li {
            color: #475569;
        }

        ul {
            margin: 12px 0 0;
            padding-left: 20px;
        }

        .contact-list {
            display: grid;
            gap: 10px;
            margin-top: 22px;
        }

        .contact-list a {
            color: #be185d;
            font-weight: 700;
        }

        .site-footer {
            padding: 24px 0;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 720px) {
            .nav {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px 0;
            }

            .nav-links {
                width: 100%;
            }

            .nav-links a {
                padding-inline: 12px;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="{{ route('home') }}">My Portfolio</a>
            <nav aria-label="Main navigation">
                <ul class="nav-links">
                    <li><a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li><a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li><a class="{{ request()->routeIs('portfolio') ? 'active' : '' }}" href="{{ route('portfolio') }}">Portfolio</a></li>
                    <li><a class="{{ request()->routeIs('skills') ? 'active' : '' }}" href="{{ route('skills') }}">Skills</a></li>
                    <li><a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <section class="page-panel">
                @yield('content')
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; {{ date('Y') }} My Portfolio. All rights reserved.
        </div>
    </footer>
</body>
</html>
