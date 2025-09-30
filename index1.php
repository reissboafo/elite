<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE LETTSOM LTD | Construction, Real Estate, Trading & Agriculture</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <style>
        /* CSS Variables */
        :root {
            --primary: #1a365d;
            --secondary: #d4af37;
            --accent: #2d3748;
            --light: #f7fafc;
            --dark: #2d3748;
            --gray: #718096;
            --green: #2d7d32;
            --transition: all 0.1s ease;
        }

        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        section {
            padding: 80px 0;
        }

        h1, h2, h3, h4 {
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
        }

        h3 {
            font-size: 1.5rem;
        }

        p {
            margin-bottom: 1rem;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--secondary);
            color: var(--primary);
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            background: #c19b2a;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #152642;
        }

        /* Header Styles */
        header {
            background: var(--primary);
            color: white;
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h1 {
            font-size: 1.8rem;
            margin-bottom: 0;
        }

        .logo span {
            color: var(--secondary);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 30px;
        }

        nav ul li a {
            font-weight: 500;
            transition: var(--transition);
        }

        nav ul li a:hover {
            color: var(--secondary);
        }

        .mobile-menu {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            position: relative;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }

        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 54, 93, 0.6);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-indicators {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            display: flex;
            gap: 10px;
        }

        .hero-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
        }

        .hero-indicator.active {
            background: var(--secondary);
            transform: scale(1.2);
        }

        /* Services Section */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            background: var(--primary);
            color: white;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        .service-content {
            padding: 25px;
        }

        /* Sector Sliders Section */
        .sectors {
            background: #f8f9fa;
        }

        .sector-slider {
            margin-bottom: 60px;
        }

        .sector-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .sector-icon {
            background: var(--primary);
            color: white;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .sector-title {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .sector-description {
            color: var(--gray);
            max-width: 600px;
        }

        .sector-slides {
            position: relative;
        }

        .sector-slide {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin: 0 15px;
        }

        .slide-image {
            height: 250px;
            overflow: hidden;
        }

        .slide-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .sector-slide:hover .slide-image img {
            transform: scale(1.05);
        }

        .slide-content {
            padding: 20px;
        }

        .slide-content h4 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .slick-prev, .slick-next {
            width: 40px;
            height: 40px;
            z-index: 10;
        }

        .slick-prev {
            left: -50px;
        }

        .slick-next {
            right: -50px;
        }

        .slick-prev:before, .slick-next:before {
            font-size: 40px;
            color: var(--primary);
        }

        /* About Section */
        .about {
            background: var(--primary);
            color: white;
        }

        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-content h2 {
            text-align: left;
        }

        .about-content h2:after {
            left: 0;
            transform: none;
        }

        .about-image {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Projects Section */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .project-card {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .project-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(26, 54, 93, 0.9);
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: var(--transition);
        }

        .project-card:hover .project-overlay {
            transform: translateY(0);
        }

        /* Contact Section */
        .contact {
            background: var(--light);
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .contact-icon {
            background: var(--primary);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-family: inherit;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-col h3 {
            color: var(--secondary);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            transition: var(--transition);
        }

        .footer-col ul li a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--secondary);
            color: var(--primary);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Agriculture-specific styling */
        .agriculture .sector-icon {
            background: var(--green);
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .slick-prev {
                left: -30px;
            }
            
            .slick-next {
                right: -30px;
            }
        }

        @media (max-width: 992px) {
            h1 {
                font-size: 2.8rem;
            }
            
            h2 {
                font-size: 2.2rem;
            }
            
            .about-container,
            .contact-container {
                grid-template-columns: 1fr;
            }
            
            .about-content h2 {
                text-align: center;
            }
            
            .about-content h2:after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .slick-prev, .slick-next {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu {
                display: block;
            }
            
            nav {
                position: fixed;
                top: 70px;
                left: 0;
                width: 100%;
                background: var(--primary);
                padding: 20px;
                transform: translateY(-100%);
                opacity: 0;
                transition: var(--transition);
                box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            }
            
            nav.active {
                transform: translateY(0);
                opacity: 1;
            }
            
            nav ul {
                flex-direction: column;
            }
            
            nav ul li {
                margin: 10px 0;
            }
            
            h1 {
                font-size: 2.5rem;
            }
            
            h2 {
                font-size: 2rem;
            }
            
            section {
                padding: 60px 0;
            }
            
            .sector-header {
                flex-direction: column;
                text-align: center;
            }
            
            .sector-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 2rem;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .sector-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <h1>ELITE <span>LETTSOM</span></h1>
            </div>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#sectors">Business Sectors</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-slider">
            <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1471194402529-8e0f5a675de6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80')"></div>
        </div>

        <div class="container">
            <div class="hero-content">
                <h1>Building Excellence, Creating Value</h1>
                <p>ELITE LETTSOM LTD is a premier provider of construction, real estate, trading, and agriculture services with a commitment to quality, innovation, and client satisfaction.</p>
                <a href="#contact" class="btn">Get In Touch</a>
                <a href="#sectors" class="btn btn-primary">Our Business Sectors</a>
            </div>
        </div>

        <div class="hero-indicators">
            <span class="hero-indicator active" onclick="goToSlide(0)"></span>
            <span class="hero-indicator" onclick="goToSlide(1)"></span>
            <span class="hero-indicator" onclick="goToSlide(2)"></span>
            <span class="hero-indicator" onclick="goToSlide(3)"></span>
            <span class="hero-indicator" onclick="goToSlide(4)"></span>
            <span class="hero-indicator" onclick="goToSlide(5)"></span>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    <div class="service-content">
                        <h3>Road & Building Construction</h3>
                        <p>Comprehensive construction services for roads, buildings, and infrastructure projects with a focus on quality and timely delivery.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <div class="service-content">
                        <h3>Civil Engineering Works</h3>
                        <p>Expert civil engineering solutions including structural design, project management, and construction supervision.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="service-content">
                        <h3>Electrical & Plumbing Works</h3>
                        <p>Professional installation, maintenance, and repair services for electrical systems and plumbing infrastructure.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="service-content">
                        <h3>Real Estate Development & Management</h3>
                        <p>End-to-end real estate services from development and investment to property management and leasing.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="service-content">
                        <h3>General Trading</h3>
                        <p>Diverse trading services across multiple sectors with a focus on quality products and reliable supply chains.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="service-content">
                        <h3>Import & Export of General Goods</h3>
                        <p>Efficient international trade services facilitating the import and export of a wide range of quality products.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon" style="background-color: var(--green);">
                        <i class="fas fa-tractor"></i>
                    </div>
                    <div class="service-content">
                        <h3>Agriculture (Farming)</h3>
                        <p>Modern agricultural practices and farming solutions focused on sustainability and high-yield production.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Business Sectors Section with Sliders -->
    <section class="sectors" id="sectors">
        <div class="container">
            <h2>Our Business Sectors</h2>
            
            <!-- Construction Sector -->
            <div class="sector-slider">
                <div class="sector-header">
                    <div class="sector-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <div>
                        <h3 class="sector-title">Construction & Civil Engineering</h3>
                        <p class="sector-description">Comprehensive construction services delivering quality infrastructure and building solutions.</p>
                    </div>
                </div>
                <div class="sector-slides construction-slider">
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Road Construction">
                        </div>
                        <div class="slide-content">
                            <h4>Road Construction</h4>
                            <p>Building and maintaining high-quality road networks for urban and rural connectivity.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Building Construction">
                        </div>
                        <div class="slide-content">
                            <h4>Building Construction</h4>
                            <p>Residential, commercial, and industrial building projects delivered on time and within budget.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Civil Engineering">
                        </div>
                        <div class="slide-content">
                            <h4>Civil Engineering Works</h4>
                            <p>Structural design, project management, and construction supervision for complex projects.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Electrical Works">
                        </div>
                        <div class="slide-content">
                            <h4>Electrical & Plumbing</h4>
                            <p>Professional installation and maintenance of electrical systems and plumbing infrastructure.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Real Estate Sector -->
            <div class="sector-slider">
                <div class="sector-header">
                    <div class="sector-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <h3 class="sector-title">Real Estate</h3>
                        <p class="sector-description">Comprehensive real estate services from development to management and investment.</p>
                    </div>
                </div>
                <div class="sector-slides real-estate-slider">
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Real Estate Development">
                        </div>
                        <div class="slide-content">
                            <h4>Real Estate Development</h4>
                            <p>Transforming visions into reality with innovative residential and commercial developments.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Property Management">
                        </div>
                        <div class="slide-content">
                            <h4>Property Management</h4>
                            <p>Comprehensive management services ensuring optimal performance of real estate assets.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1513584684374-8bab748fbf90?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Real Estate Investment">
                        </div>
                        <div class="slide-content">
                            <h4>Real Estate Investment</h4>
                            <p>Strategic investment opportunities in prime residential and commercial properties.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Trading Sector -->
            <div class="sector-slider">
                <div class="sector-header">
                    <div class="sector-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div>
                        <h3 class="sector-title">Trading & Commerce</h3>
                        <p class="sector-description">Global trading solutions connecting markets and facilitating international commerce.</p>
                    </div>
                </div>
                <div class="sector-slides trading-slider">
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="General Trading">
                        </div>
                        <div class="slide-content">
                            <h4>General Trading</h4>
                            <p>Diverse trading services across multiple product categories with reliable supply chains.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Import Services">
                        </div>
                        <div class="slide-content">
                            <h4>Import Services</h4>
                            <p>Efficient import solutions bringing quality products from global markets to local consumers.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Export Services">
                        </div>
                        <div class="slide-content">
                            <h4>Export Services</h4>
                            <p>Facilitating the export of quality products to international markets with streamlined logistics.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Agriculture Sector -->
            <div class="sector-slider agriculture">
                <div class="sector-header">
                    <div class="sector-icon">
                        <i class="fas fa-tractor"></i>
                    </div>
                    <div>
                        <h3 class="sector-title">Agriculture & Farming</h3>
                        <p class="sector-description">Modern agricultural practices focused on sustainability and high-yield production.</p>
                    </div>
                </div>
                <div class="sector-slides agriculture-slider">
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Crop Farming">
                        </div>
                        <div class="slide-content">
                            <h4>Crop Farming</h4>
                            <p>Modern cultivation techniques for high-yield production of various agricultural crops.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1471194402529-8e0f5a675de6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Livestock Farming">
                        </div>
                        <div class="slide-content">
                            <h4>Livestock Farming</h4>
                            <p>Professional animal husbandry and livestock management for sustainable production.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1574943320219-553eb213f72d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Agricultural Technology">
                        </div>
                        <div class="slide-content">
                            <h4>Agricultural Technology</h4>
                            <p>Implementing modern farming technologies for improved efficiency and productivity.</p>
                        </div>
                    </div>
                    <div class="sector-slide">
                        <div class="slide-image">
                            <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Sustainable Farming">
                        </div>
                        <div class="slide-content">
                            <h4>Sustainable Farming</h4>
                            <p>Eco-friendly agricultural practices that protect the environment while ensuring productivity.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-container">
                <div class="about-content">
                    <h2>About ELITE LETTSOM LTD</h2>
                    <p>ELITE LETTSOM LTD is a diversified company with expertise across multiple sectors including construction, real estate, trading, and agriculture. With years of experience and a commitment to excellence, we have established ourselves as a trusted partner for clients seeking quality and reliability.</p>
                    <p>Our multidisciplinary approach allows us to deliver integrated solutions that meet the evolving needs of our clients. From large-scale construction projects to international trade and sustainable agriculture, we bring professionalism, innovation, and value to every endeavor.</p>
                    <p>At ELITE LETTSOM LTD, we believe in building lasting relationships with our clients through transparency, integrity, and outstanding service delivery across all our business sectors.</p>
                    <a href="#contact" class="btn">Contact Us</a>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Construction Site">
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2>Our Projects</h2>
            <div class="projects-grid">
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Road Construction Project">
                    <div class="project-overlay">
                        <h3>Highway Infrastructure</h3>
                        <p>Major road construction project completed ahead of schedule.</p>
                    </div>
                </div>
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Commercial Building">
                    <div class="project-overlay">
                        <h3>Commercial Complex</h3>
                        <p>Modern commercial development with retail and office spaces.</p>
                    </div>
                </div>
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Agricultural Project">
                    <div class="project-overlay">
                        <h3>Agricultural Development</h3>
                        <p>Sustainable farming project implementing modern agricultural techniques.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2>Contact Us</h2>
            <div class="contact-container">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3>Our Office</h3>
                            <p>101 Edmonton Street, Adenta<br>Greater Accra Region <br> GA-001-2354</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h3>Phone</h3>
                            <p>+233 (54) 192 0052<br>+44 (738) 066 9242</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h3>Email</h3>
                            <p>info@elitelettsom.com<br>support@elitelettsom.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h3>Business Hours</h3>
                            <p>Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 1:00 PM</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contactForm">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-col">
                    <h3>ELITE LETTSOM LTD</h3>
                    <p>Building excellence and creating value through our diverse portfolio of construction, real estate, trading, and agriculture services.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#sectors">Business Sectors</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#projects">Projects</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Our Services</h3>
                    <ul>
                        <li><a href="#">Road & Building Construction</a></li>
                        <li><a href="#">Civil Engineering Works</a></li>
                        <li><a href="#">Electrical & Plumbing Works</a></li>
                        <li><a href="#">Real Estate Development</a></li>
                        <li><a href="#">General Trading</a></li>
                        <li><a href="#">Import & Export</a></li>
                        <li><a href="#">Agriculture (Farming)</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter to receive updates on our latest projects and services.</p>
                    <form class="newsletter-form">
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Your Email Address" required>
                        </div>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 ELITE LETTSOM LTD. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script>
        // Mobile Menu Toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const nav = document.querySelector('nav');
        
        mobileMenu.addEventListener('click', () => {
            nav.classList.toggle('active');
        });
        
        // Close mobile menu when clicking on a link
        const navLinks = document.querySelectorAll('nav ul li a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('active');
            });
        });
        
        // Form Submission
        const contactForm = document.getElementById('contactForm');
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Thank you for your message. We will get back to you soon!');
            contactForm.reset();
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Header background on scroll
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if(window.scrollY > 100) {
                header.style.backgroundColor = 'rgba(26, 54, 93, 0.95)';
            } else {
                header.style.backgroundColor = 'var(--primary)';
            }
        });

        // Hero Slider Functionality
        let currentHeroSlide = 0;
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroIndicators = document.querySelectorAll('.hero-indicator');
        const totalHeroSlides = heroSlides.length;
        let heroSliderInterval;

        function showHeroSlide(index) {
            // Remove active class from all slides and indicators
            heroSlides.forEach(slide => slide.classList.remove('active'));
            heroIndicators.forEach(indicator => indicator.classList.remove('active'));
            
            // Add active class to current slide and indicator
            heroSlides[index].classList.add('active');
            heroIndicators[index].classList.add('active');
        }

        function nextHeroSlide() {
            currentHeroSlide = (currentHeroSlide + 1) % totalHeroSlides;
            showHeroSlide(currentHeroSlide);
        }

        function goToSlide(index) {
            currentHeroSlide = index;
            showHeroSlide(currentHeroSlide);
            resetHeroSlider();
        }

        function resetHeroSlider() {
            clearInterval(heroSliderInterval);
            heroSliderInterval = setInterval(nextHeroSlide, 4000);
        }

        // Initialize hero slider
        document.addEventListener('DOMContentLoaded', () => {
            showHeroSlide(0);
            heroSliderInterval = setInterval(nextHeroSlide, 4000);
        });

        // Pause slider on hover
        const heroSection = document.querySelector('.hero');
        heroSection.addEventListener('mouseenter', () => {
            clearInterval(heroSliderInterval);
        });

        heroSection.addEventListener('mouseleave', () => {
            resetHeroSlider();
        });

        // Initialize Slick Sliders
        $(document).ready(function(){
            $('.construction-slider').slick({
                dots: true,
                arrows: true,
                infinite: true,
                speed: 500,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
            
            $('.real-estate-slider').slick({
                dots: true,
                arrows: true,
                infinite: true,
                speed: 500,
                slidesToShow: 2,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
            
            $('.trading-slider').slick({
                dots: true,
                arrows: true,
                infinite: true,
                speed: 500,
                slidesToShow: 2,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
            
            $('.agriculture-slider').slick({
                dots: true,
                arrows: true,
                infinite: true,
                speed: 500,
                slidesToShow: 3,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
        });
    </script>
</body>
</html>