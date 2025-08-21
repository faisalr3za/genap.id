<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>GeNAP - Gerbang Nasional Akses Prima</title>
    <meta name="description" content="GeNAP: Flexible, Affordable, Secure, Trusted network access provider across Indonesia and Singapore." />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Leaflet.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Custom Styles -->
    <style>
        /* Video Background Container */
        .hero-video-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
        }
        .hero-fallback {
            background-image: url('https://images.pexels.com/photos/4682187/pexels-photo-4682187.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2');
            background-size: cover;
            background-position: center;
            width: 100%;
            height: 100%;
        }
        /* Overlay for Text Readability */
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7); /* Increased opacity for better text readability */
            z-index: -1;
        }
        /* Parallax Hero */
        .parallax-hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8);
        }
        /* Services Section */
        .services-container {
            padding: 4rem 0;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        }
        /* Service Cards with Colorful Design */
        .service-card {
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }
        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.15);
            z-index: 10;
        }
        .card-diamond {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
        }
        .card-intermix {
            background: linear-gradient(135deg, #06b6d4, #0ea5e9);
            color: white;
        }
        .card-supermix {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
        }
        .card-ultramix {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: white;
        }
        .card-indomix {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
        }
        .card-securemix {
            background: linear-gradient(135deg, #7c2d12, #b45309);
            color: white;
        }
        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        .service-card h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 2px;
        }
        .service-card p {
            font-size: 0.95rem;
            line-height: 1.6;
            opacity: 0.9;
        }
        /* Core Values */
        .values-container {
            padding: 4rem 0;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        }
        .value-card {
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .value-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.15);
        }
        .value-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .value-flexible .value-icon { background: #3b82f6; color: white; }
        .value-affordable .value-icon { background: #10b981; color: white; }
        .value-secure .value-icon { background: #ef4444; color: white; }
        .value-trusted .value-icon { background: #f59e0b; color: white; }
        /* Map */
        .map-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 1rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            margin-top: 1rem;
        }
        #map {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        /* Contact Cards */
        .contact-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        /* WhatsApp Button */
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .whatsapp-float a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background-color: #25D366;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        .whatsapp-float a:hover {
            transform: scale(1.15);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        .whatsapp-float img {
            width: 32px;
            height: 32px;
        }
        /* Language Toggle */
        .lang-toggle {
            padding: 0.5rem;
            border-radius: 0.5rem;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }
        .lang-toggle:hover {
            border-color: #4F46E5;
            background: #f8fafc;
        }
        /* Mobile Navigation */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: -100%;
            width: 80%;
            height: 100vh;
            background: white;
            z-index: 999;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        .mobile-menu.active {
            left: 0;
        }
        .mobile-menu-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: #64748b;
        }
        .mobile-nav {
            margin-top: 2rem;
        }
        .mobile-nav a {
            display: block;
            padding: 1rem;
            color: #1e293b;
            text-decoration: none;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 500;
        }
        .mobile-nav a:hover {
            color: #4f46e5;
        }
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        /* Hamburger Icon */
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }
        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 2px;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }
            .nav-links {
                display: none;
            }
            .hero-video {
                min-height: 100vh;
            }
            .parallax-hero {
                height: auto;
                min-height: 100vh;
            }
            .container {
                padding: 0 1rem;
            }
            .service-card {
                margin-bottom: 1rem;
            }
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .contact-info {
                margin-bottom: 2rem;
            }
            .map-container {
                height: 300px;
            }
            h1 {
                font-size: 2.5rem;
            }
            h2 {
                font-size: 2rem;
            }
            h3 {
                font-size: 1.5rem;
            }
        }
        /* Accessibility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<body class="font-sans text-gray-800 bg-gray-50">
    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-close" id="menuClose">×</div>
        <div class="mobile-nav">
            <a href="#home" onclick="closeMobileMenu()">Home</a>
            <a href="#about" onclick="closeMobileMenu()">About</a>
            <a href="#collaboration" onclick="closeMobileMenu()">Collaboration</a> <!-- Added -->
            <a href="#services" onclick="closeMobileMenu()">Services</a>
            <a href="#values" onclick="closeMobileMenu()">Core Values</a>
            <a href="#contact" onclick="closeMobileMenu()">Contact</a>
        </div>
    </div>
    <div class="mobile-menu-overlay" id="menuOverlay" onclick="closeMobileMenu()"></div>
    <!-- Navigation -->
    <nav class="bg-blue-900 text-white fixed w-full z-20 shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold">
                    <a href="#home" class="hover:text-blue-300">GeNAP</a>
                </div>
                <!-- Desktop Navigation -->
                <div class="nav-links hidden md:flex items-center space-x-6">
                    <ul class="flex space-x-6">
                        <li><a href="#home" class="hover:text-blue-300" data-lang="nav-home">Home</a></li>
                        <li><a href="#about" class="hover:text-blue-300" data-lang="nav-about">About</a></li>
                        <li><a href="#collaboration" class="hover:text-blue-300" data-lang="nav-collab">Collaboration</a></li> <!-- Added -->
                        <li><a href="#services" class="hover:text-blue-300" data-lang="nav-services">Services</a></li>
                        <li><a href="#values" class="hover:text-blue-300" data-lang="nav-values">Core Values</a></li>
                        <li><a href="#contact" class="hover:text-blue-300" data-lang="nav-contact">Contact</a></li>
                    </ul>
                    <select class="lang-toggle" onchange="switchLanguage(this.value)">
                        <option value="en">English</option>
                        <option value="id">Bahasa Indonesia</option>
                    </select>
                </div>
                <!-- Mobile Hamburger -->
                <div class="hamburger md:hidden" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </nav>
    <!-- Hero Section with Video Background -->
    <section id="home" class="parallax-hero">
        <div class="hero-video-container">
            <video autoplay muted loop playsinline class="hero-video">
                <source src="data/files/genaphero.mp4" type="video/mp4">
            </video>
            <div class="hero-fallback"></div>
            <div class="hero-overlay"></div>
        </div>
        <div class="container mx-auto px-4 text-center z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 mt-8" data-lang="hero-title">Gerbang Nasional Akses Prima</h1>
            <p class="text-xl md:text-2xl mb-6" data-lang="hero-subtitle">
                Delivering <span class="font-bold">Flexible, Affordable, Secure, Trusted</span> connectivity solutions.
            </p>
            <a href="#contact" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition" data-lang="hero-cta">
                Get in Touch
            </a>
        </div>
    </section>
    <!-- About Section -->
    <section id="about" class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12" data-lang="about-title">About GeNAP</h2>
            <div class="max-w-4xl mx-auto text-lg leading-relaxed text-gray-700">
                <p class="mb-6" data-lang="about-description">
                    Gerbang Nasional Akses Prima (GeNAP) is a leading network access provider across Indonesia. Based in the strategic heartland of Central Java, we deliver high-quality, reliable, and secure internet connectivity to meet the evolving needs of businesses and communities nationwide.
                </p>
                <p data-lang="about-description-2">
                    By combining deep local insight with forward-looking technology, GeNAP stands on a simple promise: to provide Fast, Affordable, Secure, and Trusted (F.A.S.T.) digital access for Indonesia's growing digital economy. As connectivity becomes essential to progress, we stand ready — a homegrown provider with the vision and capability to support both local innovation and global engagement.
                </p>
            </div>
        </div>
    </section>

    <!-- Collaboration with DatakomNAP -->
    <section id="collaboration" class="py-16 md:py-20 bg-gradient-to-br from-blue-50 to-indigo-100">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6" data-lang="collab-title">Powered by <a href="https://bgp.tools/as/24198" target="_blank" class="underline hover:text-blue-700">AS24198</a></h2>
            <p class="text-lg text-gray-700 mb-12 max-w-4xl mx-auto" data-lang="collab-description">
                GeNAP operates as a Network Access Provider under license from <strong>Datakom Padma Jaya</strong>,
                forming a strategic joint operations initiative known as <strong>DatakomNAP</strong>.
                This collaboration combines regulatory compliance, infrastructure strength, and operational excellence
                to deliver high-performance connectivity across Indonesia.
            </p>
            <div class="flex justify-center mb-10">
                <img
                    src="/data/files/datakomnap.png"
                    alt="DatakomNAP Logo"
                    class="h-20 md:h-24 object-contain filter drop-shadow-md hover:scale-105 transition-transform duration-300"
                    onerror="this.style.display='none';" <!-- Hide if image fails to load -->
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-3">Licensed Partnership</h3>
                    <p class="text-gray-600">GeNAP leverages Datakom Padma Jaya's official NAP license to ensure full regulatory compliance and trusted service delivery.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-3">Joint Operations</h3>
                    <p class="text-gray-600">Under the DatakomNAP banner, both teams collaborate on infrastructure, support, and network management for seamless performance.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-3">National Reach, Local Expertise</h3>
                    <p class="text-gray-600">Combining GeNAP's technology vision with Datakom's operational footprint enables scalable, secure, and affordable access nationwide.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-container">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-16" data-lang="services-title">Our Services</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Diamond Service -->
                <div class="service-card card-diamond rounded-lg">
                    <div class="p-6">
                        <h3 data-lang="service-diamond-title">Diamond</h3>
                        <p data-lang="service-diamond-desc">Premium Tier-1 IP Transit Service for unparalleled speed and global connectivity.</p>
                    </div>
                </div>
                <!-- InterMIX Service -->
                <div class="service-card card-intermix rounded-lg">
                    <div class="p-6">
                        <h3 data-lang="service-intermix-title">InterMIX</h3>
                        <p data-lang="service-intermix-desc">Combines premium IP Transit with global content access via Equinix EIE, SGIX, and Google PNI.</p>
                    </div>
                </div>
                <!-- SuperMIX Service -->
                <div class="service-card card-supermix rounded-lg">
                    <div class="p-6">
                        <h3 data-lang="service-supermix-title">SuperMIX</h3>
                        <p data-lang="service-supermix-desc">InterMIX enhanced with Indonesian local internet content and internet exchange for optimal regional performance.</p>
                    </div>
                </div>
                <!-- UltraMIX Service -->
                <div class="service-card card-ultramix rounded-lg">
                    <div class="p-6">
                        <h3 data-lang="service-ultramix-title">UltraMIX</h3>
                        <p data-lang="service-ultramix-desc">Transit focused exclusively on Singapore internet exchange for specialized connectivity needs.</p>
                    </div>
                </div>
                <!-- IndoMIX Service -->
                <div class="service-card card-indomix rounded-lg">
                    <div class="p-6">
                        <h3 data-lang="service-indomix-title">IndoMIX</h3>
                        <p data-lang="service-indomix-desc">Transit to Indonesian internet content and major exchanges like IIX, OpenIXP, JKT-IX, Omadata ODIX, and CloudExchange.</p>
                    </div>
                </div>
                <!-- SecureMIX Service -->
                <div class="service-card card-securemix rounded-lg">
                    <div class="p-6">
                        <h3 data-lang="service-securemix-title">SecureMIX</h3>
                        <p data-lang="service-securemix-desc">Clean pipe IP Transit with state-of-the-art Anti-DDoS technology for secure, protected connections.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Core Values -->
    <section id="values" class="values-container">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-6" data-lang="values-title">Our F.A.S.T. Core Values</h2>
            <p class="text-lg text-gray-700 text-center mb-12 max-w-3xl mx-auto" data-lang="values-description">
                We're redefining what a network access provider can be: F.A.S.T. — Flexible, Affordable, Secure, and Trusted — built for your business.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="value-card value-flexible rounded-lg">
                    <div class="value-icon">F</div>
                    <h3 class="text-xl font-semibold mb-2" data-lang="value-flexible-title">Flexible</h3>
                    <p data-lang="value-flexible-desc">Adapting to your unique needs with customized solutions.</p>
                </div>
                <div class="value-card value-affordable rounded-lg">
                    <div class="value-icon">A</div>
                    <h3 class="text-xl font-semibold mb-2" data-lang="value-affordable-title">Affordable</h3>
                    <p data-lang="value-affordable-desc">High-quality services at competitive prices to suit your budget.</p>
                </div>
                <div class="value-card value-secure rounded-lg">
                    <div class="value-icon">S</div>
                    <h3 class="text-xl font-semibold mb-2" data-lang="value-secure-title">Secure</h3>
                    <p data-lang="value-secure-desc">Protecting your access and data in an era of digital threats.</p>
                </div>
                <div class="value-card value-trusted rounded-lg">
                    <div class="value-icon">T</div>
                    <h3 class="text-xl font-semibold mb-2" data-lang="value-trusted-title">Trusted</h3>
                    <p data-lang="value-trusted-desc">Delivering reliable and dependable services you can count on.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section -->
    <section id="contact" class="py-16 md:py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12" data-lang="contact-title">Contact Us</h2>
            <div class="flex flex-col lg:flex-row gap-8">
                <div class="lg:w-1/2 contact-info">
                    <h3 class="text-2xl font-semibold mb-6" data-lang="contact-get-in-touch">Get in Touch</h3>
                    <p class="mb-8 text-gray-700" data-lang="contact-description">Reach out to us for inquiries or support. We're here to help!</p>

                    <!-- Contact Info moved above map -->
                    <div class="mb-8">
                        <p class="flex items-center mb-3">
                            <span class="text-xl mr-3">📧</span>
                            <a href="mailto:info@genap.id" class="text-blue-600 hover:underline">info@genap.id</a>
                        </p>
                        <p class="flex items-center contact-whatsapp">
                            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" class="w-6 h-6 mr-3">
                            <a href="https://wa.me/628119900041" class="text-blue-600 hover:underline" target="_blank">+62 811-9900-041 (WhatsApp)</a>
                        </p>
                    </div>

                    <div class="contact-grid grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="contact-card">
                            <h4 class="font-semibold text-lg mb-2">Jakarta [Marketing Office]</h4>
                            <p class="text-sm">Tokopedia Tower Ciputra World 2, Jl. Prof. DR. Satrio No. 3, Karet Semanggi, Setiabudi, Jakarta Selatan, DKI Jakarta 12950, Indonesia</p>
                        </div>
                        <div class="contact-card">
                            <h4 class="font-semibold text-lg mb-2">Sukabumi</h4>
                            <p class="text-sm">Jl. Pelabuhan II No.299, Cikondang, Kec. Citamiang, Kota Sukabumi, Jawa Barat 43142, Indonesia</p>
                        </div>
                        <div class="contact-card">
                            <h4 class="font-semibold text-lg mb-2">Solo</h4>
                            <p class="text-sm">Kawasan Bisnis Terpadu The Park, Jl. Ir. Soekarno No.25, Dusun II, Madegondo, Kec. Grogol, Kabupaten Sukoharjo, Jawa Tengah, 57552, Indonesia</p>
                        </div>
                        <div class="contact-card">
                            <h4 class="font-semibold text-lg mb-2">Kebumen</h4>
                            <p class="text-sm">Jl. Letnan Jenderal Suprapto No.37-39, Keposan, Kebumen, Jawa Tengah 54311, Indonesia</p>
                        </div>
                        <div class="contact-card">
                            <h4 class="font-semibold text-lg mb-2">Surabaya</h4>
                            <p class="text-sm">Intiland Tower, Jl. Panglima Sudirman No.101-103, Embong Kaliasin, Kec. Genteng, Surabaya, Jawa Timur 60271, Indonesia</p>
                        </div>
                        <div class="contact-card">
                            <h4 class="font-semibold text-lg mb-2">Singapore [Data Center]</h4>
                            <p class="text-sm">Equinix SG3, 26A Ayer Rajah Crescent, Singapore 139963</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <h3 class="text-2xl font-semibold mb-6" data-lang="contact-locations">Our Locations</h3>
                    <div class="map-container">
                        <div id="map"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-4" data-lang="contact-map-description">Map showing our offices in Jakarta, Sukabumi, Solo, Kebumen, Surabaya, and Singapore.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <a href="https://wa.me/628119900041" target="_blank" title="Chat with us on WhatsApp">
            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" />
        </a>
    </div>
    <!-- Footer -->
    <footer class="bg-blue-900 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p data-lang="footer-text">&copy; 2025 GeNAP - Gerbang Nasional Akses Prima. All rights reserved.</p>
        </div>
    </footer>
    <!-- Translation Script -->
    <script>
        const translations = {
            en: {
                'nav-home': 'Home',
                'nav-about': 'About',
                'nav-collab': 'Collaboration', // Added
                'nav-services': 'Services',
                'nav-values': 'Core Values',
                'nav-contact': 'Contact',
                'hero-title': 'Gerbang Nasional Akses Prima',
                'hero-subtitle': 'Delivering <span class="font-bold">Flexible, Affordable, Secure, Trusted</span> connectivity solutions.',
                'hero-cta': 'Get in Touch',
                'about-title': 'About GeNAP',
                'about-description': 'Gerbang Nasional Akses Prima (GeNAP) is a leading network access provider across Indonesia. Based in the strategic heartland of Central Java, we deliver high-quality, reliable, and secure internet connectivity to meet the evolving needs of businesses and communities nationwide.',
                'about-description-2': 'By combining deep local insight with forward-looking technology, GeNAP stands on a simple promise: to provide Fast, Affordable, Secure, and Trusted (F.A.S.T.) digital access for Indonesia\'s growing digital economy. As connectivity becomes essential to progress, we stand ready — a homegrown provider with the vision and capability to support both local innovation and global engagement.',
                'services-title': 'Our Services',
                'service-diamond-title': 'Diamond',
                'service-diamond-desc': 'Premium Tier-1 IP Transit Service for unparalleled speed and global connectivity.',
                'service-intermix-title': 'InterMIX',
                'service-intermix-desc': 'Combines premium IP Transit with global content access via Equinix EIE, SGIX, and Google PNI.',
                'service-supermix-title': 'SuperMIX',
                'service-supermix-desc': 'InterMIX enhanced with Indonesian local internet content and internet exchange for optimal regional performance.',
                'service-ultramix-title': 'UltraMIX',
                'service-ultramix-desc': 'Transit focused exclusively on Singapore internet exchange for specialized connectivity needs.',
                'service-indomix-title': 'IndoMIX',
                'service-indomix-desc': 'Transit to Indonesian internet content and major exchanges like IIX, OpenIXP, JKT-IX, Omadata ODIX, and CloudExchange.',
                'service-securemix-title': 'SecureMIX',
                'service-securemix-desc': 'Clean pipe IP Transit with state-of-the-art Anti-DDoS technology for secure, protected connections.',
                'values-title': 'Our F.A.S.T. Core Values',
                'values-description': 'We\'re redefining what a network access provider can be: F.A.S.T. — Flexible, Affordable, Secure, and Trusted — built for your business.',
                'value-flexible-title': 'Flexible',
                'value-flexible-desc': 'Adapting to your unique needs with customized solutions.',
                'value-affordable-title': 'Affordable',
                'value-affordable-desc': 'High-quality services at competitive prices to suit your budget.',
                'value-secure-title': 'Secure',
                'value-secure-desc': 'Protecting your access and data in an era of digital threats.',
                'value-trusted-title': 'Trusted',
                'value-trusted-desc': 'Delivering reliable and dependable services you can count on.',
                'contact-title': 'Contact Us',
                'contact-get-in-touch': 'Get in Touch',
                'contact-description': 'Reach out to us for inquiries or support. We\'re here to help!',
                'contact-locations': 'Our Locations',
                'contact-map-description': 'Map showing our offices in Jakarta, Sukabumi, Solo, Kebumen, Surabaya, and Singapore.',
                'footer-text': '&copy; 2025 GeNAP - Gerbang Nasional Akses Prima. All rights reserved.',
                // Collaboration Section Translations - Added
                'collab-title': 'Powered by <a href="https://bgp.tools/as/24198" target="_blank" class="underline hover:text-blue-700">AS24198</a>',
                'collab-description': 'GeNAP operates as a Network Access Provider under license from <strong>Datakom Padma Jaya</strong>, forming a strategic joint operations initiative known as <strong>DatakomNAP</strong>. This collaboration combines regulatory compliance, infrastructure strength, and operational excellence to deliver high-performance connectivity across Indonesia.'
            },
            id: {
                'nav-home': 'Beranda',
                'nav-about': 'Tentang',
                'nav-collab': 'Kolaborasi', // Added
                'nav-services': 'Layanan',
                'nav-values': 'Nilai Inti',
                'nav-contact': 'Kontak',
                'hero-title': 'Gerbang Nasional Akses Prima',
                'hero-subtitle': 'Menghadirkan solusi konektivitas yang <span class="font-bold">Fleksibel, Terjangkau, Aman, dan Terpercaya</span>.',
                'hero-cta': 'Hubungi Kami',
                'about-title': 'Tentang GeNAP',
                'about-description': 'Gerbang Nasional Akses Prima (GeNAP) adalah penyedia akses jaringan terkemuka di seluruh Indonesia. Berbasis di jantung strategis Jawa Tengah, kami menyediakan konektivitas internet berkualitas tinggi, andal, dan aman untuk memenuhi kebutuhan yang terus berkembang dari bisnis dan komunitas di seluruh negeri.',
                'about-description-2': 'Dengan menggabungkan wawasan lokal yang mendalam dan teknologi mutakhir, GeNAP berdiri di atas janji sederhana: menyediakan akses digital yang Cepat, Terjangkau, Aman, dan Terpercaya (F.A.S.T.) untuk ekonomi digital Indonesia yang terus berkembang. Seiring konektivitas menjadi penting untuk kemajuan, kami siap — penyedia lokal dengan visi dan kemampuan untuk mendukung inovasi lokal dan keterlibatan global.',
                'services-title': 'Layanan Kami',
                'service-diamond-title': 'Diamond',
                'service-diamond-desc': 'Layanan IP Transit Tier-1 premium untuk kecepatan dan konektivitas global yang tak tertandingi.',
                'service-intermix-title': 'InterMIX',
                'service-intermix-desc': 'Menggabungkan IP Transit premium dengan akses konten global melalui Equinix EIE, SGIX, dan Google PNI.',
                'service-supermix-title': 'SuperMIX',
                'service-supermix-desc': 'InterMIX yang ditingkatkan dengan konten internet lokal Indonesia dan internet exchange untuk kinerja regional yang optimal.',
                'service-ultramix-title': 'UltraMIX',
                'service-ultramix-desc': 'Transit yang berfokus eksklusif pada internet exchange Singapura untuk kebutuhan konektivitas khusus.',
                'service-indomix-title': 'IndoMIX',
                'service-indomix-desc': 'Transit ke konten internet Indonesia dan pertukaran utama seperti IIX, OpenIXP, JKT-IX, Omadata ODIX, dan CloudExchange.',
                'service-securemix-title': 'SecureMIX',
                'service-securemix-desc': 'IP Transit bersih dengan teknologi Anti-DDoS mutakhir untuk koneksi yang aman dan terlindungi.',
                'values-title': 'F.A.S.T adalah nilai inti perusahaan kami',
                'values-description': 'Kami mendefinisikan ulang apa yang bisa dilakukan penyedia akses jaringan: F.A.S.T. — Fleksibel, Terjangkau, Aman, dan Terpercaya — dibangun untuk bisnis Anda.',
                'value-flexible-title': 'Fleksibel',
                'value-flexible-desc': 'Menyesuaikan dengan kebutuhan unik Anda dengan solusi yang disesuaikan.',
                'value-affordable-title': 'Terjangkau',
                'value-affordable-desc': 'Layanan berkualitas tinggi dengan harga kompetitif yang sesuai dengan anggaran Anda.',
                'value-secure-title': 'Aman',
                'value-secure-desc': 'Melindungi akses dan data Anda di era ancaman digital.',
                'value-trusted-title': 'Terpercaya',
                'value-trusted-desc': 'Menghadirkan layanan yang andal dan dapat diandalkan.',
                'contact-title': 'Kontak Kami',
                'contact-get-in-touch': 'Hubungi Kami',
                'contact-description': 'Hubungi kami untuk pertanyaan atau dukungan. Kami di sini untuk membantu!',
                'contact-locations': 'Lokasi Kami',
                'contact-map-description': 'Peta yang menunjukkan lokasi kami di Jakarta, Sukabumi, Solo, Kebumen, Surabaya, dan Singapura.',
                'footer-text': '&copy; 2025 GeNAP - Gerbang Nasional Akses Prima. Semua hak dilindungi.',
                // Kolaborasi - Added
                'collab-title': 'Didukung oleh <a href="https://bgp.tools/as/24198" target="_blank" class="underline hover:text-blue-700">AS24198</a>',
                'collab-description': 'GeNAP beroperasi sebagai Penyedia Akses Jaringan di bawah lisensi dari <strong>Datakom Padma Jaya</strong>, membentuk inisiatif operasi bersama strategis yang dikenal sebagai <strong>DatakomNAP</strong>. Kolaborasi ini menggabungkan kepatuhan regulasi, kekuatan infrastruktur, dan keunggulan operasional untuk menghadirkan konektivitas berkinerja tinggi di seluruh Indonesia.'
            }
        };

        function switchLanguage(lang) {
            Object.keys(translations[lang]).forEach(key => {
                // Special handling for titles that contain HTML (like the AS24198 link)
                if (key === 'collab-title') {
                     document.querySelectorAll(`[data-lang="${key}"]`).forEach(el => {
                         // For the collaboration title, we want to set innerHTML to render the link
                         el.innerHTML = translations[lang][key];
                     });
                } else {
                    document.querySelectorAll(`[data-lang="${key}"]`).forEach(el => {
                        el.innerHTML = translations[lang][key];
                    });
                }
            });
            localStorage.setItem('preferred-language', lang);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedLang = localStorage.getItem('preferred-language') || (navigator.language.startsWith('id') ? 'id' : 'en');
            document.querySelector('.lang-toggle').value = savedLang;
            switchLanguage(savedLang);
        });

        // Mobile Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuClose = document.getElementById('menuClose');
        const menuOverlay = document.getElementById('menuOverlay');

        function openMobileMenu() {
            mobileMenu.classList.add('active');
            menuOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('active');
            menuOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        hamburger?.addEventListener('click', openMobileMenu);
        menuClose?.addEventListener('click', closeMobileMenu);
        menuOverlay?.addEventListener('click', closeMobileMenu);

        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                    closeMobileMenu();
                }
            });
        });

        // Initialize Map
        document.addEventListener('DOMContentLoaded', function() {
            const map = L.map('map').setView([-5.5, 108.0], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            const locations = [
                { coords: [-6.2146, 106.8451], name: "Jakarta", popup: "Tokopedia Tower..." },
                { coords: [-6.9199, 107.6098], name: "Sukabumi", popup: "Jl. Pelabuhan II..." },
                { coords: [-7.5561, 110.8317], name: "Solo", popup: "The Park, Jl. Ir. Soekarno..." },
                { coords: [-7.6681, 109.6584], name: "Kebumen", popup: "Jl. Letnan Jenderal Suprapto..." },
                { coords: [-7.2653, 112.7398], name: "Surabaya", popup: "Intiland Tower..." },
                { coords: [1.2958, 103.7881], name: "Singapore", popup: "Equinix SG3, 26A Ayer Rajah Crescent..." }
            ];
            locations.forEach(loc => {
                L.marker(loc.coords).addTo(map).bindPopup(`<b>${loc.name}</b><br>${loc.popup}`);
            });
        });
    </script>
</body>
</html>
