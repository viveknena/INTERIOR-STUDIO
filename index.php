<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interior Studio | Premium Interior Design Estimator</title>
    <!-- SEO Meta Tags -->
    <meta name="description" content="Professional interior design cost estimator. Get instant quotes for your home renovation with our premium WoodMart-inspired design services.">
    <meta name="keywords" content="interior design, cost estimator, home renovation, premium decor, interior studio">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        :root {
            --wood-dark: #242424;
            --wood-accent: #8b7355;
            --wood-bg: #ffffff;
            --wood-grey: #f9f9f9;
            --wood-border: #eeeeee;
            --wood-text: #333333;
            --wood-text-muted: #777777;
            --font-serif: 'EB Garamond', serif;
            --font-sans: 'Inter', sans-serif;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            color: var(--wood-text);
            background-color: var(--wood-bg);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* WoodMart Aesthetic */
        h1, h2, h3, h4, h5 {
            font-family: var(--font-serif);
            font-weight: 500;
            color: var(--wood-dark);
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            border-bottom: 1px solid var(--wood-border);
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 90px;
        }

        .logo {
            font-family: var(--font-serif);
            font-size: 28px;
            font-weight: 700;
            color: var(--wood-dark);
            text-decoration: none;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            color: var(--wood-accent);
        }

        nav {
            display: flex;
            gap: 30px;
        }

        nav a {
            text-decoration: none;
            color: var(--wood-text);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            transition: var(--transition);
        }

        nav a:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--wood-accent);
            transition: var(--transition);
        }

        nav a:hover:after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn-wood {
            background: var(--wood-dark);
            color: #fff;
            padding: 12px 25px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-wood:hover {
            background: var(--wood-accent);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--wood-dark);
            color: var(--wood-dark);
        }

        .btn-outline:hover {
            background: var(--wood-dark);
            color: #fff;
        }

        /* Hero Section */
        .hero {
            padding: 80px 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 64px;
            line-height: 1.1;
            margin-bottom: 25px;
        }

        .hero-content p {
            font-size: 18px;
            color: var(--wood-text-muted);
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 20px 20px 60px rgba(0,0,0,0.05);
        }

        /* Estimator Form */
        .page-header {
            text-align: center;
            padding: 60px 0;
            background: var(--wood-grey);
            margin-bottom: 60px;
        }

        .page-header h2 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .estimator-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            padding-bottom: 100px;
        }

        .form-card {
            background: #fff;
            padding: 40px;
            border: 1px solid var(--wood-border);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            color: var(--wood-text-muted);
        }

        .input-control {
            width: 100%;
            padding: 15px;
            border: 1px solid var(--wood-border);
            font-family: var(--font-sans);
            font-size: 14px;
            outline: none;
            transition: var(--transition);
        }

        .input-control:focus {
            border-color: var(--wood-accent);
        }

        .budget-options {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        .budget-card {
            padding: 20px;
            border: 1px solid var(--wood-border);
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .budget-card.active {
            border-color: var(--wood-accent);
            background: var(--wood-grey);
        }

        .budget-card h4 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .budget-card p {
            font-size: 12px;
            color: var(--wood-text-muted);
        }

        .result-card {
            background: var(--wood-dark);
            color: #fff;
            padding: 40px;
            position: sticky;
            top: 130px;
            height: fit-content;
        }

        .result-card h3 {
            color: #fff;
            font-size: 24px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px;
        }

        .cost-display {
            font-size: 36px;
            font-weight: 700;
            color: var(--wood-accent);
            margin-bottom: 40px;
        }

        .breakdown-list {
            list-style: none;
        }

        .breakdown-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
        }

        .breakdown-item .spec {
            display: block;
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        /* Admin Table */
        .admin-section {
            padding: 60px 0;
        }

        .admin-controls {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
        }

        .wood-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid var(--wood-border);
        }

        .wood-table th {
            text-align: left;
            padding: 20px;
            background: var(--wood-grey);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--wood-border);
        }

        .wood-table td {
            padding: 20px;
            border-bottom: 1px solid var(--wood-border);
            font-size: 14px;
        }

        .wood-table tr:hover {
            background: var(--wood-grey);
        }

        .badge {
            padding: 4px 10px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 2px;
        }

        .badge-basic { background: #e0e0e0; color: #444; }
        .badge-premium { background: #d4e3ff; color: #0056b3; }
        .badge-luxurious { background: #fff3cd; color: #856404; }

        /* Footer */
        footer {
            background: var(--wood-dark);
            color: #fff;
            padding: 100px 0 50px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 80px;
        }

        .footer-col h4 {
            color: #fff;
            margin-bottom: 30px;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .footer-col p {
            color: #aaa;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 15px;
        }

        .footer-links a {
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--wood-accent);
            padding-left: 5px;
        }

        .footer-bottom {
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            font-size: 12px;
            color: #666;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero { grid-template-columns: 1fr; text-align: center; }
            .hero-content p { margin: 0 auto 40px; }
            .estimator-grid { grid-template-columns: 1fr; }
            .result-card { position: relative; top: 0; }
        }

        @media (max-width: 768px) {
            nav { display: none; }
            .hero-content h1 { font-size: 42px; }
            .budget-options { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .header-top { height: 70px; }
        }

        /* New Estimator Styles */
        .selection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .select-btn {
            padding: 12px;
            background: #fcfcfc;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #777;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .select-btn.active {
            background: #1a1a1a;
            color: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        input[type="range"] {
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            outline: none;
            -webkit-appearance: none;
            margin: 20px 0;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            background: #1a1a1a;
            border: 3px solid #fff;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .budget-card-vertical {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border: 1px solid var(--wood-border);
            border-radius: 12px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: var(--transition);
        }

        .budget-card-vertical.active {
            border-color: #1a1a1a;
            border-width: 2px;
        }

        .radio-circle {
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
            position: relative;
        }

        .budget-card-vertical.active .radio-circle {
            border-color: #1a1a1a;
        }

        .budget-card-vertical.active .radio-circle::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            background: #1a1a1a;
            border-radius: 50%;
        }

        .details-alert {
            background: #fff9e6;
            border: 1px solid #ffeeba;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .details-alert p {
            font-size: 13px;
            color: #856404;
            line-height: 1.5;
        }

        /* Admin Dashboard */
        .admin-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: calc(100vh - 90px);
        }

        .admin-sidebar {
            background: var(--wood-dark);
            color: #fff;
            padding: 30px;
        }

        .admin-nav-item {
            padding: 15px;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .admin-nav-item:hover, .admin-nav-item.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #fff;
            padding: 25px;
            border: 1px solid var(--wood-border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-color: var(--wood-accent);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--wood-grey);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--wood-accent);
        }

        /* Responsive Table to Cards */
        @media (max-width: 768px) {
            .admin-layout { grid-template-columns: 1fr; }
            .admin-sidebar { display: none; } /* Mobile Menu needed or tab bar */
            
            .wood-table, .wood-table thead, .wood-table tbody, .wood-table th, .wood-table td, .wood-table tr { 
                display: block; 
            }
            .wood-table thead tr { 
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            .wood-table tr { border: 1px solid var(--wood-border); margin-bottom: 15px; border-radius: 8px; padding: 15px; background: #fff; }
            .wood-table td { 
                border: none;
                position: relative;
                padding-left: 50%; 
                text-align: right;
                padding-top: 5px;
                padding-bottom: 5px;
            }
            .wood-table td:before { 
                position: absolute;
                top: 5px;
                left: 0;
                width: 45%; 
                padding-right: 10px; 
                white-space: nowrap;
                text-align: left;
                font-weight: 700;
                color: var(--wood-text-muted);
                content: attr(data-label);
            }
        }

        /* Animations */
        [x-cloak] { display: none !important; }

        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body x-data="app()" x-init="init()">
    <header>
        <div class="container">
            <div class="header-top">
                <a href="#" @click.prevent="view = 'home'; scrollTo('home')" class="logo">INTERIOR <span>STUDIO</span></a>
                
                <nav>
                    <a href="#" @click.prevent="view = 'home'; scrollTo('home')">Home</a>
                    <a href="#services" @click.prevent="view = 'home'; scrollTo('services')">Services</a>
                    <a href="#projects" @click.prevent="view = 'home'; scrollTo('projects')">Portfolio</a>
                    <a href="#consultation" @click.prevent="view = 'home'; scrollTo('consultation')">Consultation</a>
                    <a href="#contact" @click.prevent="scrollTo('footer')">Contact</a>
                </nav>

                <div class="header-actions">
                    <template x-if="loggedIn">
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <span class="form-label" style="margin: 0; font-size: 10px; color: var(--wood-accent);" x-text="role === 'admin' ? 'ADMIN' : 'USER'"></span>
                            <a href="#" @click.prevent="view = 'admin'" class="form-label" style="margin: 0; cursor: pointer; border-bottom: 1px solid var(--wood-accent);" x-text="username"></a>
                            <button @click="logout()" class="btn-wood btn-outline" style="padding: 8px 15px; font-size: 11px;">Logout</button>
                        </div>
                    </template>
                    <template x-if="!loggedIn">
                        <div style="display: flex; gap: 10px;">
                            <button @click="view = 'login'; loginType = 'signin'" class="btn-wood btn-outline" style="padding: 8px 15px; font-size: 11px;">Login</button>
                            <button @click="view = 'login'; loginType = 'signup'" class="btn-wood" style="padding: 8px 15px; font-size: 11px;">Register</button>
                        </div>
                    </template>
                    <button @click="view = 'estimator'; window.scrollTo(0,0)" class="btn-wood">
                        <i data-lucide="calculator" size="16"></i>
                        Get Quote
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- Home Section -->
        <div x-show="view === 'home'" class="fade-in">
            <!-- Hero -->
            <section id="home">
                <div class="container">
                    <div class="hero">
                        <div class="hero-content">
                            <h1>Designs that <br>Define <i>Excellence</i></h1>
                            <p>Experience the perfect blend of wood craft and modern aesthetics. We create premium spaces that reflect your unique lifestyle.</p>
                            <div style="display: flex; gap: 20px;">
                                <button @click="view = 'estimator'; window.scrollTo(0,0)" class="btn-wood" style="padding: 18px 40px; font-size: 15px;">Start Estimation</button>
                                <button @click="scrollTo('premium')" class="btn-wood btn-outline" style="padding: 18px 40px; font-size: 15px;">Premium Collection</button>
                            </div>
                        </div>
                        <div class="hero-image">
                            <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1200" alt="Interior Design">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Premium Collection Section -->
            <section id="premium" style="background: var(--wood-dark); color: #fff; padding: 100px 0;">
                <div class="container">
                    <div style="text-align: center; margin-bottom: 60px;">
                        <span class="form-label" style="color: var(--wood-accent);">The Luxury Vault</span>
                        <h2 style="color: #fff; font-size: 48px; margin-top: 10px;">Premium <i>Collection</i></h2>
                        <p style="color: #888; margin-top: 20px; max-width: 600px; margin-inline: auto;">Curated high-end materials, rare wood textures, and exclusive furniture designs for the most discerning clients.</p>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
                        <div class="form-card" style="border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.02); color: #fff; overflow: hidden; position: relative; padding: 0;">
                            <div style="position: absolute; top: 20px; right: 20px; z-index: 1; background: var(--wood-accent); color: #fff; font-size: 10px; padding: 4px 12px; font-weight: 700; text-transform: uppercase;">Limited Edition</div>
                            <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?auto=format&fit=crop&q=80&w=600" style="width: 100%; height: 280px; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            <div style="padding: 30px;">
                                <h3 style="color: #fff; font-size: 24px; margin-bottom: 10px;">Italian Marble Gloss</h3>
                                <p style="color: #888; font-size: 14px;">High-pressure laminates with authentic stone textures and scratch-resistant coating.</p>
                            </div>
                        </div>
                        <div class="form-card" style="border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.02); color: #fff; overflow: hidden; position: relative; padding: 0;">
                            <div style="position: absolute; top: 20px; right: 20px; z-index: 1; background: var(--wood-accent); color: #fff; font-size: 10px; padding: 4px 12px; font-weight: 700; text-transform: uppercase;">Handcrafted</div>
                            <img src="https://images.unsplash.com/photo-1540633513257-251c7d3938fc?auto=format&fit=crop&q=80&w=600" style="width: 100%; height: 280px; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            <div style="padding: 30px;">
                                <h3 style="color: #fff; font-size: 24px; margin-bottom: 10px;">Smoked Oak Veneer</h3>
                                <p style="color: #888; font-size: 14px;">Premium natural wood skins sourced from sustainable forests in Northern Europe.</p>
                            </div>
                        </div>
                        <div class="form-card" style="border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.02); color: #fff; overflow: hidden; position: relative; padding: 0;">
                            <div style="position: absolute; top: 20px; right: 20px; z-index: 1; background: var(--wood-accent); color: #fff; font-size: 10px; padding: 4px 12px; font-weight: 700; text-transform: uppercase;">Smart Tech</div>
                            <img src="https://images.unsplash.com/photo-1534349762230-e0cadf78f5db?auto=format&fit=crop&q=80&w=600" style="width: 100%; height: 280px; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            <div style="padding: 30px;">
                                <h3 style="color: #fff; font-size: 24px; margin-bottom: 10px;">Titanium Gold Fittings</h3>
                                <p style="color: #888; font-size: 14px;">Limited edition soft-close mechanisms and handles with 24k gold brushed finish.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Expanded Services Section -->
            <section id="services" style="padding: 100px 0; background: #fff;">
                <div class="container">
                    <div style="text-align: center; margin-bottom: 80px;">
                        <span class="form-label" style="color: var(--wood-accent);">Expert Execution</span>
                        <h2 style="font-size: 48px; margin-top: 10px;">Our Premium <i>Staff</i></h2>
                        <p style="color: var(--wood-text-muted); margin-top: 10px;">Vetted professionals for every aspect of your interior journey.</p>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px;">
                        <div class="form-card" style="border: 1px solid var(--wood-border); text-align: center; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 60px; height: 60px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i data-lucide="palette" style="color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 10px; font-size: 18px;">Interior Designer</h3>
                            <p style="font-size: 12px; color: var(--wood-text-muted);">Consultation & 3D visualizations</p>
                        </div>
                        <div class="form-card" style="border: 1px solid var(--wood-border); text-align: center; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 60px; height: 60px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i data-lucide="paint-bucket" style="color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 10px; font-size: 18px;">Senior Painter</h3>
                            <p style="font-size: 12px; color: var(--wood-text-muted);">Royal emulsion & wood polish</p>
                        </div>
                        <div class="form-card" style="border: 1px solid var(--wood-border); text-align: center; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 60px; height: 60px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i data-lucide="anvil" style="color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 10px; font-size: 18px;">Master Carpenter</h3>
                            <p style="font-size: 12px; color: var(--wood-text-muted);">Bespoke furniture & joinery</p>
                        </div>
                        <div class="form-card" style="border: 1px solid var(--wood-border); text-align: center; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 60px; height: 60px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i data-lucide="zap" style="color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 10px; font-size: 18px;">Electrician</h3>
                            <p style="font-size: 12px; color: var(--wood-text-muted);">Smart wiring & paneling</p>
                        </div>
                        <div class="form-card" style="border: 1px solid var(--wood-border); text-align: center; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 60px; height: 60px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                <i data-lucide="shapes" style="color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 10px; font-size: 18px;">POP & Gypsum</h3>
                            <p style="font-size: 12px; color: var(--wood-text-muted);">Ceilings & wall moldings</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Projects Masonry Section -->
            <section id="projects" style="padding: 100px 0; background: var(--wood-grey);">
                <div class="container">
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 60px;">
                        <div>
                            <span class="form-label" style="color: var(--wood-accent);">Our Portfolio</span>
                            <h2 style="font-size: 48px;">Signature Projects</h2>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-wood btn-outline" style="padding: 10px 20px; font-size: 12px;">All</button>
                            <button class="btn-wood btn-outline" style="padding: 10px 20px; font-size: 12px; border-color: transparent;">Living</button>
                            <button class="btn-wood btn-outline" style="padding: 10px 20px; font-size: 12px; border-color: transparent;">Kitchen</button>
                        </div>
                    </div>

                    <div style="columns: 3 300px; column-gap: 30px;">
                        <div style="margin-bottom: 30px; position: relative; overflow: hidden; border-radius: 4px;" class="project-item">
                            <img src="https://images.unsplash.com/photo-1618219908412-a29a1bb7b8ee?auto=format&fit=crop&q=80&w=800" style="width: 100%; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff;">
                                <h4 style="color: #fff; font-size: 18px;">Walnut Residence</h4>
                                <p style="font-size: 12px; opacity: 0.7;">Modern Living Room</p>
                            </div>
                        </div>
                        <div style="margin-bottom: 30px; position: relative; overflow: hidden; border-radius: 4px;">
                            <img src="https://images.unsplash.com/photo-1556911227-811c467a9fca?auto=format&fit=crop&q=80&w=800" style="width: 100%; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff;">
                                <h4 style="color: #fff; font-size: 18px;">Minimalist Kitchen</h4>
                                <p style="font-size: 12px; opacity: 0.7;">Eco-Friendly Design</p>
                            </div>
                        </div>
                        <div style="margin-bottom: 30px; position: relative; overflow: hidden; border-radius: 4px;">
                            <img src="https://images.unsplash.com/photo-1616489944847-a143222aa8ed?auto=format&fit=crop&q=80&w=800" style="width: 100%; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff;">
                                <h4 style="color: #fff; font-size: 18px;">Azure Suite</h4>
                                <p style="font-size: 12px; opacity: 0.7;">Master Bedroom</p>
                            </div>
                        </div>
                        <div style="margin-bottom: 30px; position: relative; overflow: hidden; border-radius: 4px;">
                            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=800" style="width: 100%; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff;">
                                <h4 style="color: #fff; font-size: 18px;">The Atrium Office</h4>
                                <p style="font-size: 12px; opacity: 0.7;">Commercial Workspace</p>
                            </div>
                        </div>
                        <div style="margin-bottom: 30px; position: relative; overflow: hidden; border-radius: 4px;">
                            <img src="https://images.unsplash.com/photo-1616176483028-6441359c821a?auto=format&fit=crop&q=80&w=800" style="width: 100%; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff;">
                                <h4 style="color: #fff; font-size: 18px;">Golden Hour Dining</h4>
                                <p style="font-size: 12px; opacity: 0.7;">Bespoke Furniture</p>
                            </div>
                        </div>
                        <div style="margin-bottom: 30px; position: relative; overflow: hidden; border-radius: 4px;">
                            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=800" style="width: 100%; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(transparent, rgba(0,0,0,0.8)); color: #fff;">
                                <h4 style="color: #fff; font-size: 18px;">Zen Space</h4>
                                <p style="font-size: 12px; opacity: 0.7;">Outdoor Living</p>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- Consultation Section -->
            <section id="consultation" style="padding: 100px 0; background: #fff;">
                <div class="container">
                    <div style="text-align: center; margin-bottom: 60px;">
                        <span class="form-label" style="color: var(--wood-accent);">Get Started Today</span>
                        <h2 style="font-size: 48px; margin-top: 10px;">Book Your Free <i>Design Consultation</i></h2>
                        <p style="color: var(--wood-text-muted); margin-top: 20px; max-width: 600px; margin-inline: auto;">Take the first step towards your dream home with a complimentary session tailored to your needs.</p>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                        <!-- Virtual Consultation -->
                        <div class="form-card" style="text-align: center; border: 1px solid var(--wood-border); padding: 50px 30px; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 80px; height: 80px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                                <i data-lucide="video" style="width: 32px; height: 32px; color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 15px; font-size: 24px;">Virtual Consultation</h3>
                            <p style="font-size: 14px; color: var(--wood-text-muted); margin-bottom: 30px;">Connect with us from the comfort of your home via video call.</p>
                            <button class="btn-wood" style="width: 100%;">Book Video Call</button>
                        </div>

                        <!-- Home Visit -->
                        <div class="form-card" style="text-align: center; border: 1px solid var(--wood-border); padding: 50px 30px; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 80px; height: 80px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                                <i data-lucide="map-pin" style="width: 32px; height: 32px; color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 15px; font-size: 24px;">Home Visit</h3>
                            <p style="font-size: 14px; color: var(--wood-text-muted); margin-bottom: 30px;">Our senior designer will visit your site for precise measurements.</p>
                            <button class="btn-wood" style="width: 100%;">Schedule Visit</button>
                        </div>

                        <!-- Studio Visit -->
                        <div class="form-card" style="text-align: center; border: 1px solid var(--wood-border); padding: 50px 30px; transition: var(--transition);" onmouseover="this.style.borderColor='var(--wood-accent)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='var(--wood-border)'; this.style.transform='none'">
                            <div style="width: 80px; height: 80px; background: var(--wood-grey); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                                <i data-lucide="building" style="width: 32px; height: 32px; color: var(--wood-accent);"></i>
                            </div>
                            <h3 style="margin-bottom: 15px; font-size: 24px;">Studio Visit</h3>
                            <p style="font-size: 14px; color: var(--wood-text-muted); margin-bottom: 30px;">Visit our experience center to touch and feel the materials.</p>
                            <button class="btn-wood" style="width: 100%;">Visit Studio</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Estimator Section -->
        <section x-show="view === 'estimator'" class="fade-in">
            <div class="page-header" style="background: transparent; padding-bottom: 20px;">
                <div class="container" style="text-align: left;">
                    <h2 style="font-size: 32px; font-weight: 700;">Get Calculate Estimate</h2>
                </div>
            </div>

            <div class="container" style="max-width: 600px; margin: 0 auto;">
                <div class="form-card" style="border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: none;">
                    
                    <!-- User Name & Contact -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 10px;">USER NAME</label>
                            <input type="text" x-model="form.customerName" class="input-control" placeholder="Enter Name" style="background: #f9f9f9; border: none; border-radius: 12px;">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 10px;">CONTACT NUMBER</label>
                            <input type="text" x-model="form.contactNumber" class="input-control" placeholder="Enter Phone" style="background: #f9f9f9; border: none; border-radius: 12px;">
                        </div>
                    </div>

                    <!-- Property Type -->
                    <div class="form-group">
                        <label class="form-label" style="font-size: 10px;">PROPERTY TYPE</label>
                        <div class="selection-grid">
                            <button @click="form.propertyType = 'Apartment'" :class="form.propertyType === 'Apartment' ? 'active' : ''" class="select-btn">Apartment</button>
                            <button @click="form.propertyType = 'Villa'" :class="form.propertyType === 'Villa' ? 'active' : ''" class="select-btn">Villa</button>
                            <button @click="form.propertyType = 'Tenement'" :class="form.propertyType === 'Tenement' ? 'active' : ''" class="select-btn">Tenement</button>
                        </div>
                    </div>

                    <!-- Configuration -->
                    <div class="form-group">
                        <label class="form-label" style="font-size: 10px;">CONFIGURATION</label>
                        <div class="selection-grid" style="grid-template-columns: repeat(4, 1fr);">
                            <button @click="form.bhk = '1 BHK'" :class="form.bhk === '1 BHK' ? 'active' : ''" class="select-btn">1 BHK</button>
                            <button @click="form.bhk = '2 BHK'" :class="form.bhk === '2 BHK' ? 'active' : ''" class="select-btn">2 BHK</button>
                            <button @click="form.bhk = '3 BHK'" :class="form.bhk === '3 BHK' ? 'active' : ''" class="select-btn">3 BHK</button>
                            <button @click="form.bhk = '4+ BHK'" :class="form.bhk === '4+ BHK' ? 'active' : ''" class="select-btn">4+ BHK</button>
                        </div>
                    </div>

                    <!-- Carpet Area -->
                    <div class="form-group">
                        <label class="form-label" style="font-size: 10px;">CARPET AREA (SQ. FT.)</label>
                        <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 10px;">
                            <div style="background: #f9f9f9; padding: 10px 20px; border-radius: 8px; border: 1px solid #eee; display: flex; align-items: baseline; gap: 5px;">
                                <span style="font-weight: 700; font-size: 18px;" x-text="form.carpetArea"></span>
                                <span style="font-size: 12px; color: #777;">sq.ft</span>
                            </div>
                        </div>
                        <input type="range" x-model="form.carpetArea" min="300" max="10000" step="50">
                        <div style="display: flex; justify-content: space-between; font-size: 11px; color: #999; font-weight: 600;">
                            <span>300 sq.ft</span>
                            <span>10,000 sq.ft</span>
                        </div>
                    </div>

                    <!-- Budget Plan -->
                    <div class="form-group">
                        <label class="form-label" style="font-size: 10px;">BUDGET PLAN</label>
                        
                        <div class="budget-card-vertical" :class="form.budgetType === 'Basic' ? 'active' : ''" @click="form.budgetType = 'Basic'">
                            <div>
                                <h4 style="font-family: var(--font-sans); font-weight: 700; font-size: 15px; margin: 0;">Basic</h4>
                                <span style="font-size: 11px; color: #777;">₹700/sq.ft</span>
                            </div>
                            <div class="radio-circle"></div>
                        </div>

                        <div class="budget-card-vertical" :class="form.budgetType === 'Premium' ? 'active' : ''" @click="form.budgetType = 'Premium'">
                            <div>
                                <h4 style="font-family: var(--font-sans); font-weight: 700; font-size: 15px; margin: 0;">Premium</h4>
                                <span style="font-size: 11px; color: #777;">₹1200/sq.ft</span>
                            </div>
                            <div class="radio-circle"></div>
                        </div>

                        <div class="budget-card-vertical" :class="form.budgetType === 'Luxurious' ? 'active' : ''" @click="form.budgetType = 'Luxurious'">
                            <div>
                                <h4 style="font-family: var(--font-sans); font-weight: 700; font-size: 15px; margin: 0;">Luxurious</h4>
                                <span style="font-size: 11px; color: #777;">₹1800/sq.ft</span>
                            </div>
                            <div class="radio-circle"></div>
                        </div>
                    </div>

                    <!-- Plan Details Box -->
                    <div class="details-alert">
                        <p style="font-weight: 700; margin-bottom: 5px; color: #856404;">Details:</p>
                        <p x-show="form.budgetType === 'Basic'">Standard commercial plywood, basic hardware, and 0.8mm standard laminates for essential durability.</p>
                        <p x-show="form.budgetType === 'Premium'">BWR A-grade plywood, premium hardware (Kich, Ozone, etc.), and enhanced textures for a refined look.</p>
                        <p x-show="form.budgetType === 'Luxurious'">BWR-710 Marine grade plywood, top-tier hardware (Hettich, Hafele), and high-gloss acrylic finishes.</p>
                    </div>

                    <!-- Additional Requirements -->
                    <div class="form-group">
                        <label class="form-label" style="font-size: 10px;">ADDITIONAL REQUIREMENTS</label>
                        
                        <div class="selection-grid" style="grid-template-columns: repeat(2, 1fr);">
                            <template x-for="(item, index) in addOns.furniture" :key="'furn_'+index">
                                <div 
                                    @click="item.selected = !item.selected" 
                                    :class="item.selected ? 'active' : ''" 
                                    class="select-btn"
                                    style="display: flex; justify-content: space-between; align-items: center; text-align: left; padding: 10px 15px;"
                                >
                                    <span x-text="item.name"></span>
                                    <i x-show="item.selected" data-lucide="check" size="14"></i>
                                </div>
                            </template>
                            <template x-for="(item, index) in addOns.services" :key="'serv_'+index">
                                <div 
                                    @click="item.selected = !item.selected" 
                                    :class="item.selected ? 'active' : ''" 
                                    class="select-btn"
                                    style="display: flex; justify-content: space-between; align-items: center; text-align: left; padding: 10px 15px;"
                                >
                                    <span x-text="item.name"></span>
                                    <i x-show="item.selected" data-lucide="check" size="14"></i>
                                </div>
                            </template>
                        </div>
                    </div>

                    <button @click="calculate()" class="btn-wood" style="width: 100%; padding: 18px; margin-top: 30px; border-radius: 12px; font-size: 14px;">Calculate Estimate</button>
                    
                    <div x-show="estimation" style="margin-top: 40px; border-top: 2px dashed #eee; padding-top: 30px;" class="fade-in">
                        <h3 style="text-align: center; margin-bottom: 10px;">Total Estimate</h3>
                        <div style="font-size: 42px; font-weight: 700; color: var(--wood-accent); text-align: center; margin-bottom: 30px;" x-text="formatINR(estimation.total_cost)"></div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <button @click="generatePDF()" class="btn-wood btn-outline" style="width: 100%; border-radius: 12px; justify-content: center;">
                                <i data-lucide="download" size="16"></i> Download PDF
                            </button>
                            <button @click="sendToWhatsApp()" class="btn-wood" style="width: 100%; border-radius: 12px; justify-content: center; background: #25D366; border-color: #25D366;">
                                <i data-lucide="message-circle" size="16"></i> Send to Client
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Login / Register Section -->
        <section x-show="view === 'login'" class="fade-in">
            <div class="container" style="max-width: 450px; padding: 100px 0;">
                <div class="form-card">
                    <div style="display: flex; gap: 20px; margin-bottom: 30px; border-bottom: 1px solid var(--wood-border);">
                        <button @click="loginType = 'signin'" :class="loginType === 'signin' ? 'active' : ''" class="form-label" style="padding-bottom: 10px; cursor: pointer; border: none; background: none;" :style="loginType === 'signin' ? 'color: var(--wood-accent); border-bottom: 2px solid var(--wood-accent)' : ''">Sign In</button>
                        <button @click="loginType = 'signup'" :class="loginType === 'signup' ? 'active' : ''" class="form-label" style="padding-bottom: 10px; cursor: pointer; border: none; background: none;" :style="loginType === 'signup' ? 'color: var(--wood-accent); border-bottom: 2px solid var(--wood-accent)' : ''">Sign Up</button>
                    </div>

                    <div x-show="loginType === 'signin'">
                        <h2 style="margin-bottom: 20px;">Welcome Back</h2>
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" x-model="loginForm.username" class="input-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" x-model="loginForm.password" class="input-control">
                        </div>
                        <button @click="login()" class="btn-wood" style="width: 100%;">Sign In</button>
                    </div>

                    <div x-show="loginType === 'signup'">
                        <h2 style="margin-bottom: 20px;">Join Us</h2>
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" x-model="registerForm.full_name" class="input-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" x-model="registerForm.username" class="input-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" x-model="registerForm.password" class="input-control">
                        </div>
                        <button @click="register()" class="btn-wood" style="width: 100%;">Create Account</button>
                    </div>

                    <p x-show="loginError" x-text="loginError" style="color: red; font-size: 12px; margin-top: 15px; text-align: center;"></p>
                    <p x-show="loginSuccess" x-text="loginSuccess" style="color: green; font-size: 12px; margin-top: 15px; text-align: center;"></p>
                </div>
            </div>
        </section>

        <!-- Admin / User Section -->
        <!-- Admin / User Section -->
        <section x-show="view === 'admin'" class="fade-in">
            <div class="admin-layout" style="background: #f9f9f9;">
                
                <!-- Sidebar (Admin Only) -->
                <div class="admin-sidebar" x-show="role === 'admin'">
                    <div style="margin-bottom: 40px; text-align: center;">
                        <h3 style="font-family: var(--font-serif); font-size: 24px; color: #fff;">Admin<span style="color:var(--wood-accent)">Panel</span></h3>
                    </div>
                    <div @click="adminView = 'dashboard'" :class="adminView === 'dashboard' ? 'active' : ''" class="admin-nav-item">
                        <i data-lucide="layout-dashboard" size="18"></i> Dashboard
                    </div>
                    <div @click="adminView = 'leads'" :class="adminView === 'leads' ? 'active' : ''" class="admin-nav-item">
                        <i data-lucide="users" size="18"></i> Leads / Quotes
                    </div>
                    <div @click="logout()" class="admin-nav-item" style="margin-top: 50px; color: #ff6b6b;">
                        <i data-lucide="log-out" size="18"></i> Logout
                    </div>
                </div>

                <!-- Main Content -->
                <div style="padding: 30px; width: 100%;">
                    
                    <!-- Mobile / Tablet Nav Controls -->
                    <div class="mobile-nav-controls" style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;" x-show="role === 'admin'">
                        <button @click="adminView = 'dashboard'" class="btn-wood btn-outline" :style="adminView === 'dashboard' ? 'background:var(--wood-dark);color:#fff' : ''" style="padding: 8px 15px; font-size: 12px; display: none;" class="mobile-only-btn">Dashboard</button>
                        <button @click="adminView = 'leads'" class="btn-wood btn-outline" :style="adminView === 'leads' ? 'background:var(--wood-dark);color:#fff' : ''" style="padding: 8px 15px; font-size: 12px; display: none;" class="mobile-only-btn">Leads</button>
                        <style>@media(max-width: 768px) { .mobile-only-btn { display: inline-block !important; } }</style>
                    </div>

                    <!-- Dashboard View -->
                    <div x-show="adminView === 'dashboard' && role === 'admin'" class="fade-in">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                            <h2 style="font-size: 28px;">Dashboard Overview</h2>
                            <button @click="fetchAdminStats()" class="btn-wood btn-outline" style="padding: 8px 15px; font-size: 12px;"><i data-lucide="refresh-ccw" size="14"></i> Refresh</button>
                        </div>

                        <div class="dashboard-grid">
                            <!-- Stats Cards -->
                            <div class="stat-card">
                                <div class="stat-icon"><i data-lucide="file-text"></i></div>
                                <div>
                                    <p style="font-size: 11px; color: #777; text-transform: uppercase; font-weight: 700;">Total Quotes</p>
                                    <h3 style="font-size: 24px; margin: 0; font-family: var(--font-sans);" x-text="adminStats.total_requests"></h3>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;"><i data-lucide="indian-rupee"></i></div>
                                <div>
                                    <p style="font-size: 11px; color: #777; text-transform: uppercase; font-weight: 700;">Est. Revenue</p>
                                    <h3 style="font-size: 24px; margin: 0; font-family: var(--font-sans);" x-text="new Intl.NumberFormat('en-IN', { notation: 'compact', compactDisplay: 'short' }).format(adminStats.total_revenue)"></h3>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon" style="background: #fff3e0; color: #f57c00;"><i data-lucide="star"></i></div>
                                <div>
                                    <p style="font-size: 11px; color: #777; text-transform: uppercase; font-weight: 700;">Popular Plan</p>
                                    <h3 style="font-size: 24px; margin: 0; font-family: var(--font-sans);" x-text="adminStats.popular_plan"></h3>
                                </div>
                            </div>
                        </div>

                        <div class="form-card" style="padding: 0; overflow: hidden; border: 1px solid var(--wood-border);">
                            <div style="padding: 20px; border-bottom: 1px solid var(--wood-border); background: #fafafa;">
                                <h4 style="margin: 0; font-size: 16px;">Recent Activity</h4>
                            </div>
                            <div style="overflow-x: auto;">
                                <table class="wood-table" style="border: none;">
                                    <tbody>
                                        <template x-for="activity in adminStats.recent_activity || []">
                                            <tr>
                                                <td style="padding: 15px;" data-label="Customer">
                                                    <span style="font-weight: 600;" x-text="activity.customer_name"></span><br>
                                                    <span style="font-size: 11px; color: #999;" x-text="new Date(activity.created_at).toLocaleDateString()"></span>
                                                </td>
                                                <td style="padding: 15px; text-align: right;" data-label="Amount">
                                                    <span style="font-weight: 700; color: var(--wood-accent);" x-text="formatINR(activity.total_cost)"></span>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="!adminStats.recent_activity || adminStats.recent_activity.length === 0">
                                            <td colspan="2" style="text-align: center; padding: 20px; color: #999;">No recent activity</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Leads View / User View -->
                    <div x-show="adminView === 'leads' || role !== 'admin'" class="fade-in">
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px;">
                            <div>
                                <h2 x-text="role === 'admin' ? 'All Leads' : 'My Quotations'"></h2>
                                <p style="color: var(--wood-text-muted); font-size: 14px;" x-text="role === 'admin' ? 'Manage and track all customer inquiries' : 'History of your interior estimations'"></p>
                            </div>
                            <div style="display: flex; gap: 10px;">
                                <button @click="fetchQuotations()" class="btn-wood btn-outline" style="padding: 10px 15px;"><i data-lucide="refresh-cw" size="16"></i></button>
                            </div>
                        </div>

                        <div class="form-card" style="padding: 0; border: none; background: transparent;">
                            <table class="wood-table">
                                <thead x-show="quotations.length > 0">
                                    <tr>
                                        <th>Client Details</th>
                                        <th>Property Spec</th>
                                        <th>Plan</th>
                                        <th>Estimate</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="q in quotations">
                                        <tr>
                                            <td data-label="Client">
                                                <span x-text="q.customer_name" style="font-weight: 600; font-family: var(--font-serif); font-size: 16px;"></span>
                                            </td>
                                            <td data-label="Property">
                                                <span x-text="q.property_type + ' (' + q.bhk + ')'"></span><br>
                                                <span style="font-size: 11px; color: var(--wood-text-muted);" x-text="q.carpet_area + ' sq.ft'"></span>
                                            </td>
                                            <td data-label="Plan">
                                                <span class="badge" :class="'badge-' + q.budget_type.toLowerCase()" x-text="q.budget_type"></span>
                                            </td>
                                            <td data-label="Estimate" x-text="formatINR(q.total_cost)" style="font-weight: 700; color: var(--wood-accent);"></td>
                                            <td data-label="Date" x-text="new Date(q.created_at).toLocaleDateString()" style="font-size: 13px; color: #777;"></td>
                                            <td data-label="Actions">
                                                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                                    <button @click="downloadQuotation(q)" title="Download" style="border:1px solid #ddd; padding: 6px; border-radius: 4px; background: #fff; cursor: pointer; color:var(--wood-text-muted);"><i data-lucide="download" size="16"></i></button>
                                                    <button @click="deleteQuotation(q.id)" title="Delete" style="border:1px solid #fee; padding: 6px; border-radius: 4px; background: #fff5f5; cursor: pointer; color:red;"><i data-lucide="trash-2" size="16"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="quotations.length === 0">
                                        <td colspan="6" style="text-align: center; padding: 40px; color: #999;">No quotations found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col" id="contact">
                    <a href="#" class="logo" style="color: #fff; margin-bottom: 30px; display: block;">INTERIOR <span>STUDIO</span></a>
                    <p>Sophisticated design solutions for modern living. We specialize in creating high-end environments with professional craftsmanship.</p>
                </div>
                <div class="footer-col">
                    <h4>Collections</h4>
                    <ul class="footer-links">
                        <li><a href="#">Living Room</a></li>
                        <li><a href="#">Luxury Bedrooms</a></li>
                        <li><a href="#">Modular Kitchens</a></li>
                        <li><a href="#">Home Offices</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Process</a></li>
                        <li><a href="#">Expert Team</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <p>123 WoodMart Ave, <br>Design District, Rajkot</p>
                    <p>+91 6356651811 <br>hello@interiorstudio.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; <?php echo date('Y'); ?> Interior Studio. Built with WoodMart Aesthetic. All rights reserved.
            </div>
        </div>
    </footer>

    <a href="https://wa.me/916356651811?text=Hello!%20I%20would%20like%20to%20inquire%20about%20interior%20design%20services." target="_blank" style="position: fixed; bottom: 30px; right: 30px; background: #25D366; color: #fff; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(0,0,0,0.3); z-index: 9999; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        <i data-lucide="message-circle" style="width: 32px; height: 32px;"></i>
    </a>

    <script>
        function app() {
            return {
                view: 'home',
                adminView: 'dashboard',
                loggedIn: false,
                role: null,
                username: null,
                loginType: 'signin',
                loginForm: { username: '', password: '' },
                registerForm: { username: '', password: '', full_name: '' },
                loginError: '',
                loginSuccess: '',
                form: {
                    customerName: '',
                    contactNumber: '',
                    propertyType: 'Apartment',
                    bhk: '2 BHK',
                    carpetArea: 1200,
                    budgetType: 'Premium'
                },
                addOns: {
                    furniture: [
                        { name: "TV Unit", selected: false, cost: 25000 },
                        { name: "Modular Kitchen", selected: false, cost: 150000 },
                        { name: "Dressing Table", selected: false, cost: 15000 },
                        { name: "Mandir Design", selected: false, cost: 20000 },
                        { name: "Sofa Design", selected: false, cost: 45000 },
                        { name: "Dining Table", selected: false, cost: 35000 },
                        { name: "Living Room", selected: false, cost: 60000 },
                        { name: "Bed Room", selected: false, cost: 50000 },
                        { name: "Master Bedroom", selected: false, cost: 80000 },
                        { name: "Curtain Design", selected: false, cost: 12000 },
                    ],
                    services: [
                        { name: "False Ceiling (POP)", selected: false, cost: 35000 },
                        { name: "Paint (Colors & Shades)", selected: false, cost: 30000 },
                        { name: "Wallpaper", selected: false, cost: 15000 },
                        { name: "Electrician Work", selected: false, cost: 20000 },
                    ]
                },
                budgetRates: {
                    Basic: 700,
                    Premium: 1200,
                    Luxurious: 1800
                },
                materialBreakdown: {
                    Basic: [
                        { item: "Plywood", specification: "Standard Commercial Plywood", percentage: 40 },
                        { item: "Hardware", specification: "Basic Local Hardware", percentage: 15 },
                        { item: "Laminate", specification: "0.95mm Standard Finish", percentage: 15 },
                        { item: "Labor", specification: "Standard Carpentry", percentage: 20 },
                        { item: "Misc", specification: "Interior relataid ", percentage: 10 },
                    ],
                    Premium: [
                        { item: "Plywood", specification: "BWR A Grade Plywood", percentage: 45 },
                        { item: "Hardware", specification: "Kich / Ozone Hardware", percentage: 20 },
                        { item: "Laminate", specification: "1.0mm Premium Texture", percentage: 15 },
                        { item: "Labor", specification: "Skilled Finishing", percentage: 15 },
                        { item: "Misc", specification: "Soft-close mechanisms", percentage: 5 },
                    ],
                    Luxurious: [
                        { item: "Plywood", specification: "BWR-710 Marine Grade", percentage: 45 },
                        { item: "Hardware", specification: "Hettich / Hafele Hardware", percentage: 25 },
                        { item: "Laminate", specification: "1.2mm High-Gloss / Acrylic", percentage: 15 },
                        { item: "Labor", specification: "Expert Craftsmanship", percentage: 10 },
                        { item: "Misc", specification: "Smart Storage Solutions", percentage: 5 },
                    ]
                },
                estimation: null,
                quotations: [],
                adminStats: {
                    total_requests: 0,
                    total_revenue: 0,
                    popular_plan: '-',
                    recent_activity: []
                },

                init() {
                    this.checkAuth();
                    lucide.createIcons();
                    this.$watch('view', () => {
                        this.$nextTick(() => lucide.createIcons());
                        if (this.view === 'admin') {
                            this.fetchQuotations();
                            this.fetchAdminStats();
                        }
                    });
                },

                scrollTo(id) {
                    const el = document.getElementById(id);
                    if (el) {
                        const headerOffset = 100;
                        const elementPosition = el.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: "smooth"
                        });
                    }
                },

                async checkAuth() {
                    const res = await fetch('api.php?action=check_auth');
                    const data = await res.json();
                    this.loggedIn = data.logged_in;
                    this.role = data.role;
                    this.username = data.username;
                    
                    if (this.role === 'admin') {
                        window.location.href = 'admin.php';
                    }
                },

                async login() {
                    this.loginError = '';
                    if (!this.loginForm.username || !this.loginForm.password) {
                        this.loginError = 'Please enter both username and password.';
                        return;
                    }

                    const res = await fetch('api.php?action=login', {
                        method: 'POST',
                        body: JSON.stringify(this.loginForm)
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.loggedIn = true;
                        this.role = data.role;
                        this.username = data.username;
                        
                        // Redirect to standalone dashboard if admin
                        if (this.role === 'admin') {
                            window.location.href = 'admin.php';
                        } else {
                            this.view = 'admin'; // User view remains here for now
                            this.fetchQuotations();
                        }
                    } else {
                        this.loginError = data.message;
                    }
                },

                async register() {
                    this.loginError = '';
                    this.loginSuccess = '';
                    const res = await fetch('api.php?action=register', {
                        method: 'POST',
                        body: JSON.stringify(this.registerForm)
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.loginSuccess = 'Registration successful! You can now sign in.';
                        this.loginType = 'signin';
                    } else {
                        this.loginError = data.message;
                    }
                },

                async logout() {
                    await fetch('api.php?action=logout');
                    this.loggedIn = false;
                    this.role = null;
                    this.username = null;
                    this.view = 'home';
                },

                async calculate() {
                    // Validation
                    if (!this.form.customerName || this.form.customerName.trim() === '') {
                        alert('Please enter your Name.');
                        return;
                    }
                    if (!this.form.contactNumber || this.form.contactNumber.trim() === '') {
                        alert('Please enter your Contact Number.');
                        return;
                    }
                    if (!this.form.carpetArea || isNaN(this.form.carpetArea) || this.form.carpetArea <= 0) {
                        alert('Please enter a valid Carpet Area.');
                        return;
                    }
                    if (!this.form.propertyType || this.form.propertyType.trim() === '') {
                        alert('Please select a Property Type.');
                        return;
                    }
                     if (!this.form.budgetType || this.form.budgetType.trim() === '') {
                        alert('Please select a Budget Plan.');
                        return;
                    }
                    
                    let total = this.form.carpetArea * this.budgetRates[this.form.budgetType];
                    
                    // Add Add-ons cost
                    let addOnCost = 0;
                    this.addOns.furniture.forEach(item => {
                        if(item.selected) addOnCost += item.cost;
                    });
                    this.addOns.services.forEach(item => {
                        if(item.selected) addOnCost += item.cost;
                    });
                    
                    total += addOnCost;

                    const data = {
                        customer_name: this.form.customerName,
                        property_type: this.form.propertyType,
                        bhk: this.form.bhk,
                        carpet_area: this.form.carpetArea,
                        budget_type: this.form.budgetType,
                        total_cost: total,
                        contact_number: this.form.contactNumber                    };

                    const res = await fetch('api.php?action=quotations', {
                        method: 'POST',
                        body: JSON.stringify(data)
                    });
                    
                    if (res.ok) {
                        this.estimation = data;
                        this.$nextTick(() => lucide.createIcons());
                    }
                },

                async fetchQuotations() {
                    const res = await fetch('api.php?action=quotations');
                    if (res.ok) {
                        this.quotations = await res.json();
                        this.$nextTick(() => lucide.createIcons());
                    }
                },

                async fetchAdminStats() {
                    if (this.role !== 'admin') return;
                    const res = await fetch('api.php?action=admin_stats');
                    if (res.ok) {
                        this.adminStats = await res.json();
                    }
                },

                async deleteQuotation(id) {
                    if (!confirm('Are you sure?')) return;
                    await fetch('api.php?action=delete_quotation', {
                        method: 'POST',
                        body: JSON.stringify({ id })
                    });
                    this.fetchQuotations();
                },

                formatINR(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        style: 'currency',
                        currency: 'INR',
                        maximumFractionDigits: 0
                    }).format(amount);
                },

                downloadQuotation(q) {
                    this.estimation = q;
                    this.$nextTick(() => this.generatePDF());
                },

                async generatePDF() {
                    const data = this.estimation;
                    const container = document.createElement('div');
                    container.style.position = 'absolute';
                    container.style.left = '-9999px';
                    container.style.top = '0';
                    container.style.width = '800px';
                    container.style.backgroundColor = '#ffffff';
                    container.style.color = '#333';
                    container.style.fontFamily = "'Inter', sans-serif";
                    container.style.padding = '60px';

                    const breakdown = this.materialBreakdown[data.budget_type];
                    
                    // Add Add-ons to PDF
                    let addOnsHtml = '';
                    const selectedFurniture = this.addOns.furniture.filter(i => i.selected);
                    const selectedServices = this.addOns.services.filter(i => i.selected);

                    if (selectedFurniture.length > 0 || selectedServices.length > 0) {
                        addOnsHtml += `
                        <div style="margin-bottom: 60px;">
                            <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 20px;">Additional Requirements</h3>
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: #242424; color: #ffffff;">
                                        <th style="text-align: left; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Item / Service</th>
                                        <th style="text-align: right; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Cost</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${selectedFurniture.map(item => `
                                        <tr style="border-bottom: 1px solid #eee;">
                                            <td style="padding: 15px; font-size: 13px; font-weight: 600;">${item.name}</td>
                                            <td style="padding: 15px; font-size: 13px; text-align: right; font-weight: 600;">${this.formatINR(item.cost)}</td>
                                        </tr>
                                    `).join('')}
                                    ${selectedServices.map(item => `
                                        <tr style="border-bottom: 1px solid #eee;">
                                            <td style="padding: 15px; font-size: 13px; font-weight: 600;">${item.name}</td>
                                            <td style="padding: 15px; font-size: 13px; text-align: right; font-weight: 600;">${this.formatINR(item.cost)}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                        `;
                    }

                    container.innerHTML = `
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 60px; border-bottom: 2px solid #eee; padding-bottom: 30px;">
                            <div>
                                <h1 style="font-family: 'EB Garamond', serif; font-size: 32px; margin: 0; color: #242424;">INTERIOR STUDIO</h1>
                                <p style="font-size: 12px; color: #8b7355; text-transform: uppercase; letter-spacing: 0.2em; margin-top: 4px;">Premium Design Solutions</p>
                            </div>
                            <div style="text-align: right;">
                                <h2 style="font-size: 14px; font-weight: 700; margin: 0;">QUOTATION</h2>
                                <p style="font-size: 12px; color: #777; margin-top: 4px;">Date: ${new Date().toLocaleDateString()}</p>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 60px;">
                            <div>
                                <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 15px;">Customer Details</h3>
                                <p style="font-size: 16px; font-weight: 600; margin: 0;">${data.customer_name}</p>
                                <p style="font-size: 14px; color: #555; margin: 4px 0;">${data.property_type} (${data.bhk})</p>
                                <p style="font-size: 14px; color: #555; margin: 0;">Area: ${data.carpet_area} sq. ft.</p>
                                <p style="font-size: 14px; color: #555; margin: 0;">Contact: ${this.form.contactNumber}</p>
                            </div>
                            <div style="background-color: #f9f9f9; padding: 25px; border-radius: 4px; text-align: right; border: 1px solid #eee;">
                                <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 10px;">Total Estimate</h3>
                                <p style="font-size: 28px; font-weight: 700; margin: 0; color: #8b7355;">${this.formatINR(data.total_cost)}</p>
                                <p style="font-size: 12px; color: #777; margin-top: 4px;">Plan: ${data.budget_type}</p>
                            </div>
                        </div>

                        <div style="margin-bottom: 60px;">
                            <h3 style="font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; margin-bottom: 20px;">Material Breakdown (Standard)</h3>
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: #242424; color: #ffffff;">
                                        <th style="text-align: left; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Item</th>
                                        <th style="text-align: left; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Specification</th>
                                        <th style="text-align: right; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Share</th>
                                        <th style="text-align: right; padding: 12px 15px; font-size: 11px; text-transform: uppercase;">Cost (Approx)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${breakdown.map((item, index) => `
                                        <tr style="border-bottom: 1px solid #eee;">
                                            <td style="padding: 15px; font-size: 13px; font-weight: 600;">${item.item}</td>
                                            <td style="padding: 15px; font-size: 13px; color: #555;">${item.specification}</td>
                                            <td style="padding: 15px; font-size: 13px; text-align: right;">${item.percentage}%</td>
                                            <td style="padding: 15px; font-size: 13px; text-align: right; font-weight: 600;">${this.formatINR(((data.total_cost - (this.addOns.furniture.reduce((a,b)=>a+(b.selected?b.cost:0),0) + this.addOns.services.reduce((a,b)=>a+(b.selected?b.cost:0),0))) * item.percentage) / 100)}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>

                        ${addOnsHtml}

                        <div style="display: flex; justify-content: space-between; margin-top: 100px;">
                            <div style="width: 200px; text-align: center;">
                                <div style="border-top: 1px solid #242424; padding-top: 10px;">
                                    <p style="font-size: 12px; font-weight: 600; margin: 0;">Customer Signature</p>
                                </div>
                            </div>
                            <div style="width: 200px; text-align: center;">
                                <div style="border-top: 1px solid #242424; padding-top: 10px;">
                                    <p style="font-size: 12px; font-weight: 600; margin: 0;">Studio Representative</p>
                                </div>
                            </div>
                        </div>
                    `;

                    document.body.appendChild(container);

                    try {
                        const canvas = await html2canvas(container, { scale: 2 });
                        const imgData = canvas.toDataURL('image/png');
                        const { jsPDF } = window.jspdf;
                        const pdf = new jsPDF('p', 'mm', 'a4');
                        const imgProps = pdf.getImageProperties(imgData);
                        const pdfWidth = pdf.internal.pageSize.getWidth();
                        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
                        pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                        pdf.save(`Quotation_${data.customer_name.replace(/\s+/g, "_")}.pdf`);
                    } catch (error) {
                        console.error("PDF Export Error:", error);
                    } finally {
                        document.body.removeChild(container);
                    }
                },

                sendToWhatsApp() {
                    const phone = this.form.contactNumber;
                    if (!phone) {
                        alert('Please enter a contact number to send via WhatsApp');
                        return;
                    }
                    
                    const data = this.estimation;
                    let message = `*INTERIOR STUDIO ESTIMATE*\n`;
                    message += `--------------------------------\n`;
                    message += `*Customer:* ${data.customer_name}\n`;
                    message += `*Property:* ${data.property_type} (${data.bhk})\n`;
                    message += `*Area:* ${data.carpet_area} sq.ft\n`;
                    message += `*Plan:* ${data.budget_type}\n`;
                    message += `--------------------------------\n\n`;
                    
                    const furniture = this.addOns.furniture.filter(i => i.selected);
                    const services = this.addOns.services.filter(i => i.selected);
                    
                    if (furniture.length > 0 || services.length > 0) {
                        message += `*ADDITIONAL REQUIREMENTS*\n`;
                        
                        if (furniture.length > 0) {
                            furniture.forEach(i => {
                                message += `• ${i.name}: ${this.formatINR(i.cost)}\n`;
                            });
                        }
                        
                        if (services.length > 0) {
                            services.forEach(i => {
                                message += `• ${i.name}: ${this.formatINR(i.cost)}\n`;
                            });
                        }
                        message += `\n`;
                    }
                    
                    // Base Cost (approx calculation wrapper)
                    const addOnTotal = (furniture.reduce((a,b)=>a+b.cost,0) + services.reduce((a,b)=>a+b.cost,0));
                    const baseCost = data.total_cost - addOnTotal;
                    
                    message += `*Base Construction:* ${this.formatINR(baseCost)}\n`;
                    message += `*Add-ons Total:* ${this.formatINR(addOnTotal)}\n`;
                    message += `--------------------------------\n`;
                    message += `*GRAND TOTAL: ${this.formatINR(data.total_cost)}*\n`;
                    message += `--------------------------------\n`;
                    message += `\n(Please check the attached PDF for detailed material breakdown)`;

                    // Trigger PDF download first
                    this.generatePDF();
                    
                    setTimeout(() => {
                        alert("The PDF Quotation has been generated and downloaded.\n\nWhatsApp will now open. Please ATTACH the downloaded PDF file to the chat.");
                        const url = `https://wa.me/${phone.replace(/\D/g,'')}?text=${encodeURIComponent(message)}`;
                        window.open(url, '_blank');
                    }, 1500);
                }
            }
        }
    </script>
</body>
</html>
