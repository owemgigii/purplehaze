<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>PurpleHaze</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                font-family: 'DM Sans', sans-serif;
                background-color: #f5f0ff;
                color: #2e1a47;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            header {
                width: 100%;
                max-width: 960px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 1.5rem 2rem;
            }
            .brand {
                font-family: 'Playfair Display', serif;
                font-size: 1.5rem;
                font-weight: 700;
                color: #6b21a8;
                letter-spacing: 1px;
            }
            nav a {
                display: inline-block;
                padding: 0.4rem 1.2rem;
                border: 1px solid #c4b5fd;
                border-radius: 20px;
                font-size: 0.875rem;
                color: #6b21a8;
                text-decoration: none;
                margin-left: 0.5rem;
                transition: all 0.2s;
                background: white;
            }
            nav a:hover {
                background: #6b21a8;
                color: white;
                border-color: #6b21a8;
            }
            main {
                display: flex;
                flex-direction: column;
                align-items: center;
                width: 100%;
                max-width: 960px;
                padding: 2rem;
                gap: 3rem;
            }
            .hero {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 1.5rem;
                padding: 3rem 2rem;
                background: linear-gradient(135deg, #ede9fe, #f5f0ff);
                border-radius: 24px;
                width: 100%;
                border: 1px solid #ddd6fe;
            }
            .hero img {
                width: 380px;
                height: 260px;
                object-fit: cover;
                border-radius: 16px;
                box-shadow: 0 8px 32px rgba(107,33,168,0.15);
                border: 3px solid #c4b5fd;
            }
            .hero h1 {
                font-family: 'Playfair Display', serif;
                font-size: 2.5rem;
                font-weight: 700;
                color: #6b21a8;
                line-height: 1.2;
            }
            .hero span {
                color: #a855f7;
            }
            .hero p {
                font-size: 1rem;
                color: #7c3aed;
                max-width: 500px;
                line-height: 1.7;
                opacity: 0.8;
            }
            .badges {
                display: flex;
                gap: 0.75rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            .badge {
                background: #ede9fe;
                color: #6b21a8;
                border: 1px solid #c4b5fd;
                padding: 0.3rem 1rem;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 500;
            }
            .btn {
                display: inline-block;
                background: #6b21a8;
                color: #fff;
                padding: 0.75rem 2rem;
                border-radius: 25px;
                font-size: 0.95rem;
                font-weight: 500;
                text-decoration: none;
                transition: all 0.2s;
                box-shadow: 0 4px 14px rgba(107,33,168,0.3);
            }
            .btn:hover {
                background: #581c87;
                transform: translateY(-1px);
                box-shadow: 0 6px 20px rgba(107,33,168,0.4);
            }
            .features {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 1.5rem;
                width: 100%;
            }
            .feature-card {
                background: white;
                border-radius: 16px;
                padding: 1.5rem;
                border: 1px solid #ede9fe;
                text-align: center;
                box-shadow: 0 2px 8px rgba(107,33,168,0.06);
            }
            .feature-card .icon {
                font-size: 2rem;
                margin-bottom: 0.75rem;
            }
            .feature-card h3 {
                font-family: 'Playfair Display', serif;
                font-size: 1rem;
                font-weight: 600;
                color: #6b21a8;
                margin-bottom: 0.5rem;
            }
            .feature-card p {
                font-size: 0.825rem;
                color: #9ca3af;
                line-height: 1.5;
            }
            footer {
                font-size: 0.8rem;
                color: #c4b5fd;
                padding: 2rem;
            }
        </style>
    </head>
    <body>
        <header>
            <div class="brand">✦ PurpleHaze</div>
            @if (Route::has('login'))
                <nav>
                    @auth
                        <a href="{{ url('/dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Join Us</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main>
            <div class="hero">
                <img
                    src="{{ asset('images/purple.jpg') }}"
                    alt="PurpleHaze"
                />
                <h1>Welcome to <span>PurpleHaze</span></h1>
                <p>A dreamy space for those who breathe lavender, live in lilac, and see the world through violet-tinted eyes.</p>
                <div class="badges">
                    <span class="badge">💜 Purple Aesthetic</span>
                    <span class="badge">🌸 Lavender Vibes</span>
                    <span class="badge">✨ Violet Dreams</span>
                </div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn">Enter Your Space</a>
                @else
                    <a href="{{ route('register') }}" class="btn">Join the Purple Side</a>
                @endauth
            </div>

            <div class="features">
                <div class="feature-card">
                    <div class="icon">💜</div>
                    <h3>Purple Community</h3>
                    <p>Connect with fellow purple lovers from around the world.</p>
                </div>
                <div class="feature-card">
                    <div class="icon">🌸</div>
                    <h3>Lavender Mood</h3>
                    <p>Curated content that matches your purple aesthetic perfectly.</p>
                </div>
                <div class="feature-card">
                    <div class="icon">✨</div>
                    <h3>Violet Dreams</h3>
                    <p>A calming space designed entirely around the color you love.</p>
                </div>
            </div>
        </main>

        <footer>✦ PurpleHaze — Made for purple lovers, by purple lovers ✦</footer>
    </body>
</html>