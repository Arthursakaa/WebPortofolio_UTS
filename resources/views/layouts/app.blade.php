<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Arthur Dewantara | Portfolio')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Inter:wght@300;400;600&family=JetBrains+Mono&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --accent: #2563eb;
            --accent-soft: #dbeafe;
            --border: #e2e8f0;
            --mono: 'JetBrains Mono', monospace;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            background-color: var(--bg-primary);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ── NAVIGATION ── */
        nav {
            position: fixed;
            top: 0; width: 100%;
            padding: 1.5rem 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            z-index: 1000;
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: -1px;
            color: var(--text-main);
            text-decoration: none;
        }

        .nav-links { display: flex; gap: 2.5rem; list-style: none; }
        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .nav-links a:hover { color: var(--accent); }

        /* ── GLOBAL ELEMENTS ── */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
        section { padding: 100px 0; }
        
        .section-header { margin-bottom: 4rem; }
        .label {
            font-family: var(--mono);
            color: var(--accent);
            font-size: 0.8rem;
            margin-bottom: 1rem;
            display: inline-block;
            background: var(--accent-soft);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-weight: 600;
        }

        /* ── CONTACT SECTION ── */
        .contact-section {
            padding: 80px 0;
            background-color: var(--bg-primary);
        }
        .contact-wrapper {
            max-width: 700px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        .contact-wrapper h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .contact-wrapper p {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }
        .social-links {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .social-item {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .social-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 1.2rem;
            color: var(--text-muted);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
        }
        
        .social-icon:hover {
            background: var(--accent-soft);
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }

        /* ── FOOTER ── */
        footer {
            padding: 4rem 0;
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
            text-align: center;
            font-family: var(--mono);
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        
        /* Utility Classes */
        .btn-submit {
            background: var(--accent);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); }
        
        @media (max-width: 768px) {
            nav { padding: 1rem 5%; }
            .nav-links { display: none; } /* Could add hamburger menu later */
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav>
        <a href="#" class="logo">S. ARTHUR / CS</a>
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#work">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="{{ route('admin.dashboard') }}" style="color: var(--accent);"><i class="fas fa-lock" style="margin-right:0.3rem;"></i> Admin</a></li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} // I Gede Saka Arthur Dewantara // Built with Laravel
        </div>
    </footer>

    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });
    </script>
    @stack('scripts')
</body>
</html>