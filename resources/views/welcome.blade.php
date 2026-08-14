<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AK Properties | Premium Student Living</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --accent: #2563eb;
            --text-main: #334155;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            background-color: var(--white);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            background: var(--white);
            border-bottom: 1px solid var(--border-color);
            z-index: 1000;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo span {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .btn-portal {
            background-color: var(--primary);
            color: var(--white);
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }

        .btn-portal:hover {
            background-color: var(--accent);
        }

        /* Hero Section */
        .hero {
            max-width: 1280px;
            margin: 0 auto;
            padding: 80px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.15;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }

        .hero-content p {
            font-size: 1.125rem;
            color: var(--text-muted);
            margin-bottom: 32px;
        }

        .hero-image-wrapper {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            border: 1px solid var(--border-color);
        }

        .hero-image-wrapper img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            display: block;
        }

        /* Listings Section */
        .listings {
            background: var(--bg-light);
            padding: 80px 24px;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-header {
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-size: 2rem;
            color: var(--primary);
            font-weight: 700;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px -6px rgba(0, 0, 0, 0.08);
        }

        .card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid var(--border-color);
        }

        .card-content {
            padding: 24px;
        }

        .card-content h3 {
            font-size: 1.15rem;
            color: var(--primary);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .card-content p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: var(--primary);
            color: var(--white);
            padding: 48px 24px;
        }

        .footer-container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-links {
            display: flex;
            gap: 24px;
            list-style: none;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--white);
        }

        .footer-copy {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .grid {
                grid-template-columns: 1fr;
            }
            .nav-links {
                display: none;
            }
            .footer-container {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="nav-container">
            <a href="/" class="logo">AK<span>Properties</span></a>
            
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="/about">About Us</a></li>
                <li><a href="/hostels">Hostels</a></li>
                <li><a href="/contact">Contact</a></li>
            </ul>

            <div class="nav-actions">
                <a href="/login" class="btn-portal">Portal Login</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Modern Student Living, Right on Campus.</h1>
            <p>Browse our selection of premium, verified hostels designed for academic focus, comfort, and safety.</p>
            <a href="/hostels" class="btn-portal" style="display: inline-block;">Explore Available Hostels</a>
        </div>
        <div class="hero-image-wrapper">
            <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1000&q=80" alt="Modern Student Accommodation Building">
        </div>
    </section>

    <!-- Listings Section -->
    <section class="listings">
        <div class="container">
            <div class="section-header">
                <h2>Featured Hostels</h2>
            </div>

            <div class="grid">
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=800&q=80" alt="Hostel Room">
                    <div class="card-content">
                        <h3>Achimota Grove Hall</h3>
                        <p>Spacious single occupancy rooms with dedicated study desks and high-speed fiber internet.</p>
                    </div>
                </div>
                
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=800&q=80" alt="Apartment Style Room">
                    <div class="card-content">
                        <h3>AK Executive Hostels</h3>
                        <p>Modern apartment-style student living featuring shared kitchen and lounge facilities.</p>
                    </div>
                </div>
                
                <div class="card">
                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80" alt="Campus View Plaza">
                    <div class="card-content">
                        <h3>UDS Campus View Plaza</h3>
                        <p>Conveniently located minutes from lecture halls with 24/7 security and laundry services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-copy">
                &copy; 2026 AK Properties. All rights reserved.
            </div>
            <ul class="footer-links">
                <li><a href="/privacy">Privacy Policy</a></li>
                <li><a href="/terms">Terms of Service</a></li>
                <li><a href="/support">Support Center</a></li>
            </ul>
        </div>
    </footer>

</body>
</html>