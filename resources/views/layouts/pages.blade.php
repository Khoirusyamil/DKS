<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('image/logoBPS3.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Flatpicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script> {{-- Bahasa Indonesia --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* ==================== BACKGROUND SYSTEM ==================== */
    body {
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
        position: relative;
        background: transparent;
        min-height: 100vh;
    }

    /* Background Image - Layer 1 (Paling Belakang) */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('{{ asset('image/perpus.jpeg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        opacity: 5.55;        /* 🔥 NAIKKAN */
        z-index: -3;
    }

    /* Gradient Overlay - Layer 2 (Tengah) */
    body::after {
        content: '';
        position: fixed;
        inset: 0;
        background: linear-gradient(135deg,
            rgba(30, 64, 175, 0.55),   /* blue-800 */
            rgba(37, 99, 235, 0.55),   /* blue-600 */
            rgba(59, 130, 246, 0.55)   /* blue-500 */
        );
        z-index: -2;
    }



    /* Dot Pattern Overlay - Layer 3 */
    .page-wrapper {
        position: relative;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.8s ease;
    }

    .page-wrapper::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
        background-size: 20px 20px;
        z-index: -1;
        pointer-events: none;
    }
    
    .page-wrapper.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Navbar Styles */
    .navbar {
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(76, 99, 210, 0.9);
        backdrop-filter: blur(20px);
        z-index: 9999 !important;
        padding: 1rem 2rem;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .navbar-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .logo img {
        height: 40px;        
        width: auto;         
        display: block;    
        border-radius: 10%;  
    }

    .nav-menu {
        display: flex;
        list-style: none;
        gap: 1rem;
        align-items: center;
    }

    .nav-link {
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
        cursor: pointer;
        padding: 0.5rem 1.2rem;
        border-radius: 25px;
        position: relative;
        font-size: 1rem;
        text-align: center;
        white-space: nowrap;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .btn-logout {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        font: inherit;
        padding: 0.5rem 1.2rem;
        border-radius: 25px;
        font-size: 1rem;
        text-align: center;
        white-space: nowrap;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .btn-logout:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    /* Dropdown Styles */
    .dropdown {
        position: relative;
    }

    .dropdown .nav-link {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background: rgba(76, 99, 210, 0.95);
        backdrop-filter: blur(15px);
        list-style: none;
        padding: 0.5rem 0;
        margin: 0;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        display: none;
        min-width: 220px;
        z-index: 1;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dropdown-menu li a {
        display: block;
        padding: 0.8rem 1.5rem;
        color: white;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .dropdown-menu li a:hover {
        background: rgba(124, 58, 237, 0.8);
        color: white;
        padding-left: 2rem;
    }

    .dropdown:hover .dropdown-menu {
        display: block;
    }

    /* Hero Section - BACKGROUND TRANSPARENT */
    .hero {
        min-height: 100vh;
        background-color: transparent !important;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2rem 4rem;
        overflow: hidden;
        gap: 20rem;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)" /></svg>');
        opacity: 0.3;
    }

    .hero-content {
        color: white;
        max-width: 600px;
        z-index: 2;
        animation: slideInLeft 1s ease-out;
    }

    .hero-content p:first-child {
        font-size: 1rem;
        margin-bottom: 0.5rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 300;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.1;
        background: linear-gradient(45deg, #ffffff, #e0e7ff, #c7d2fe);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .hero-content p:last-of-type {
        font-size: 1.1rem;
        margin-bottom: 2.5rem;
        opacity: 0.95;
        line-height: 1.7;
        font-weight: 300;
    }

    .cta-button {
        background-color: #f8ca19;
        color: white;
        padding: 1rem 2.5rem;
        border: none;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 8px 25px rgba(248, 202, 25, 0.4);
    }

    .cta-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 40px rgba(248, 202, 25, 0.6);
        background-color: #d9a859;
    }

    /* 3D Geometric Shape */
    .geometric-3d {
        position: relative;
        width: 300px;
        height: 300px;
        perspective: 1200px;
        z-index: 3;
        animation: float 8s ease-in-out infinite;
    }

    .geometric-3d::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(168, 85, 247, 0.2) 0%, transparent 70%);
        transform: translate(-50%, -50%);
        border-radius: 50%;
        animation: pulse 4s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.3; }
        50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.1; }
    }

    .cube-container {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 200px;
        height: 200px;
        transform-style: preserve-3d;
        transform: translate(-50%, -50%) rotateX(-20deg) rotateY(45deg) rotateZ(10deg);
        animation: rotateCube 20s linear infinite;
    }

    .cube-face {
        position: absolute;
        width: 200px;
        height: 200px;
        opacity: 0.6;
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(15px);
        box-shadow: 
            0 8px 32px rgba(0, 0, 0, 0.2),
            inset 0 2px 10px rgba(255, 255, 255, 0.1);
    }

    .cube-face.front {
        background: linear-gradient(135deg, 
            rgba(34, 197, 94, 0.4), 
            rgba(16, 185, 129, 0.4), 
            rgba(5, 150, 105, 0.4));
        transform: translateZ(100px);
    }

    .cube-face.back {
        background: linear-gradient(135deg, 
            rgba(59, 130, 246, 0.4), 
            rgba(37, 99, 235, 0.4), 
            rgba(29, 78, 216, 0.4));
        transform: translateZ(-100px);
    }

    .cube-face.right {
        background: linear-gradient(135deg, 
            rgba(168, 85, 247, 0.4), 
            rgba(147, 51, 234, 0.4), 
            rgba(126, 34, 206, 0.4));
        transform: rotateY(90deg) translateZ(100px);
    }

    .cube-face.left {
        background: linear-gradient(135deg, 
            rgba(236, 72, 153, 0.4), 
            rgba(219, 39, 119, 0.4), 
            rgba(190, 24, 93, 0.4));
        transform: rotateY(-90deg) translateZ(100px);
    }

    .cube-face.top {
        background: linear-gradient(135deg, 
            rgba(245, 158, 11, 0.4), 
            rgba(217, 119, 6, 0.4), 
            rgba(180, 83, 9, 0.4));
        transform: rotateX(90deg) translateZ(100px);
    }

    .cube-face.bottom {
        background: linear-gradient(135deg, 
            rgba(239, 68, 68, 0.4), 
            rgba(220, 38, 38, 0.4), 
            rgba(185, 28, 28, 0.4));
        transform: rotateX(-90deg) translateZ(100px);
    }

    @keyframes rotateCube {
        0% { transform: translate(-50%, -50%) rotateX(-20deg) rotateY(45deg) rotateZ(10deg); }
        25% { transform: translate(-50%, -50%) rotateX(-10deg) rotateY(135deg) rotateZ(5deg); }
        50% { transform: translate(-50%, -50%) rotateX(-30deg) rotateY(225deg) rotateZ(15deg); }
        75% { transform: translate(-50%, -50%) rotateX(-15deg) rotateY(315deg) rotateZ(8deg); }
        100% { transform: translate(-50%, -50%) rotateX(-20deg) rotateY(405deg) rotateZ(10deg); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) scale(1); }
        25% { transform: translateY(-15px) scale(1.02); }
        50% { transform: translateY(-25px) scale(1.05); }
        75% { transform: translateY(-10px) scale(1.02); }
    }

    @keyframes slideInLeft {
        0% { opacity: 0; transform: translateX(-50px); }
        100% { opacity: 1; transform: translateX(0); }
    }

    /* Info Section - BACKGROUND TRANSPARENT */
    .info-section {
        background-color: transparent !important;
        padding: 8rem 4rem;
        position: relative;
    }

    .info-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: linear-gradient(180deg, rgba(76, 99, 210, 0) 0%, rgba(76, 99, 210, 0.1) 100%);
    }

    .info-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
    }

    .carousel-container {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(25px);
        border-radius: 25px;
        padding: 3.5rem;
        max-width: 900px;
        width: 100%;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        animation: slideInUp 1s ease-out 0.5s both;
        z-index: 1;
    }

    .carousel-container h2{
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.1;
        background: linear-gradient(45deg, #ffffff, #e0e7ff, #c7d2fe);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    @keyframes slideInUp {
        0% { opacity: 0; transform: translateY(50px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .carousel-header {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 2.5rem;
        text-align: center;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .carousel-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .carousel-track {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        width: 300%;
    }

    .carousel-slide {
        width: 33.333%;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 2.5rem;
        border-left: 5px solid #f8ca19;
        backdrop-filter: blur(10px);
    }

    .carousel-slide h3 {
        color: white;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .carousel-slide p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.05rem;
        line-height: 1.7;
        text-align: justify;
    }

    .carousel-nav {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        margin-top: 3rem;
    }

    .carousel-btn {
        background-color: #f8ca19;
        color: white;
        border: none;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.4rem;
        box-shadow: 0 8px 25px rgba(248, 202, 25, 0.3);
    }

    .carousel-btn:hover {
        background-color: #d9a859;
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(248, 202, 25, 0.5);
    }

    .carousel-btn:disabled {
        background: rgba(255, 255, 255, 0.3);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .carousel-indicators {
        display: flex;
        justify-content: center;
        gap: 1rem;
    }

    .carousel-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.4);
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .carousel-dot.active {
        background: #f8ca19;
        transform: scale(1.3);
        border: 2px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 0 15px rgba(248, 202, 25, 0.6);
    }

    /* Upload Section - BACKGROUND TRANSPARENT */
    .upload-section {
        padding: 5rem 4rem;
        background-color: transparent !important;
    }

    .upload-container {
        background-color: rgba(101, 91, 205, 0.3);
        backdrop-filter: blur(25px);
        border-radius: 25px;
        padding: 5rem 4rem;
        max-width: 890px;
        margin: 0 auto;
        text-align: center;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .upload-container h2{
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.1;
        background: linear-gradient(45deg, #ffffff, #e0e7ff, #c7d2fe);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .upload-header {
        color: #ffffff;
    }

    .upload-description {
        color: rgba(255,255,255,0.9);
        margin-bottom: 50px;
    }

    .upload-button {
        display: inline-block;
        background-color: #f8ca19; 
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .upload-button:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 40px rgba(217, 168, 89, 0.6);
        background-color: #d9a859;
    }

    /* Footer - BACKGROUND TRANSPARENT */
    .contact-section {
        background-color: transparent !important;
        position: relative;
        overflow: hidden;
    }

    .footer {
        background: rgba(76, 99, 210, 0.9);
        color: white;
        padding: 6rem 2rem 2rem;
        position: relative;
        margin-top: 0;
        overflow: hidden;
    }


    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr 1.5fr;
        gap: 4rem;
        align-items: start;
        position: relative;
        z-index: 7;
    }

    .footer-info {
        padding-right: 1rem;
    }

    .footer-logo {
        display: inline-block;
        margin-bottom: 1.5rem;
        padding: 12px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .footer-logo:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .footer-logo img {
        width: 60px;
        height: auto;
        display: block;
        border-radius: 10%;
    }

    .footer-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #ffffff;
        letter-spacing: 0.5px;
        line-height: 1.4;
    }

    .footer-description {
        font-size: 0.95rem;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.85);
        text-align: justify;
    }

    .footer-links {
        padding-top: 0;
    }

    .footer-heading {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: #ffffff;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 3px;
        background: #f8ca19;
        border-radius: 2px;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links ul li {
        margin-bottom: 12px;
    }

    .footer-links ul li a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        padding: 5px 0;
    }

    .footer-links ul li a i {
        font-size: 10px;
        margin-right: 10px;
        transition: transform 0.3s ease;
        color: #f8ca19;
    }

    .footer-links ul li a:hover {
        color: #f8ca19;
        padding-left: 8px;
    }

    .footer-links ul li a:hover i {
        transform: translateX(5px);
    }

    .footer-contact {
        padding-top: 0;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.2rem;
        padding: 10px 12px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .contact-item:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
        border-color: rgba(248, 202, 25, 0.3);
    }

    .contact-item i {
        font-size: 16px;
        color: #f8ca19;
        min-width: 28px;
        margin-top: 3px;
    }

    .contact-item > div {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .contact-label {
        font-size: 10px;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .contact-item a,
    .contact-item span {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.3s ease;
    }

    .contact-item a:hover {
        color: #f8ca19;
    }

    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 2rem 1rem;
        margin-top: 3rem;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        position: relative;
        z-index: 7;
    }

    .footer-bottom p {
        margin: 0;
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.75);
    }

    .social-links {
        display: flex;
        gap: 12px;
    }

    .social-links a {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .social-links a:hover {
        background: #f8ca19;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(248, 202, 25, 0.4);
        border-color: #f8ca19;
    }

    .social-links a i {
        font-size: 16px;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }
        
        .footer-info {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 768px) {
        .hero {
            padding: 2rem 1rem;
            gap: 2rem;
            flex-direction: column;
        }

        .footer {
            padding: 4rem 1.5rem 1.5rem;
        }

        .footer::before {
            top: -60px;
            height: 120px;
        }

        .footer-container {
            grid-template-columns: 1fr;
            gap: 2.5rem;
        }

        .info-section {
            padding: 4rem 1rem;
        }
        
        .carousel-container {
            padding: 1.5rem;
        }

        .upload-section {
            padding: 3rem 1rem;
        }

        .upload-container {
            padding: 2rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .hero-content h1 {
            font-size: 2rem;
        }
        
        .geometric-3d {
            width: 200px;
            height: 200px;
        }

        .cube-container,
        .cube-face {
            width: 150px;
            height: 150px;
        }
    }

    .fas {
        font-family: "Font Awesome 6 Free" !important;
        font-weight: 900 !important;
    }

    .fab {
        font-family: "Font Awesome 6 Brands" !important;
        font-weight: 400 !important;
    }

    .alert-success {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #16a34a;
        color: #fff;
        padding: 15px 20px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,.2);
        z-index: 9999;
        animation: slideIn .4s ease;
    }

    .alert-success button {
        background: transparent;
        border: none;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

</style>
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
<nav class="navbar">
    <div class="navbar-container">
        <div class="logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('image/logoBPS.png') }}" alt="LogoPDS">
            </a>
        </div>

        <ul class="nav-menu">
            <li><a class="nav-link" data-target="hero">Home</a></li>
            <li><a class="nav-link" data-target="features">Feature</a></li>
            <li><a class="nav-link" data-target="info">About</a></li>
            <li><a class="nav-link" data-target="categories">Category</a></li>
            <li><a class="nav-link" data-target="statistics">Statistik</a></li>

            @auth
                @if(auth()->user()->role === 'user')
                    <li><a class="nav-link" data-target="upload">Upload</a></li>
                @endif

                <li><a href="{{ route('user.dashboard') }}" class="nav-link">Dashboard</a></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn-logout">Logout</button>
                    </form>
                </li>
            @endauth

            @guest
                <li><a href="{{ route('login') }}" class="nav-link">Login</a></li>
            @endguest
        </ul>
    </div>
</nav>

    @yield('content')

    <!-- Footer -->
    <section id="contact" class="contact-section">
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-info">
                    <div class="footer-logo">
                        <img src="{{ asset('image/logoBPS.png') }}" alt="Logo PDS">
                    </div>
                    <h3 class="footer-title">PENGELOLAAN DOKUMENTASI STATISTIK</h3>
                    <p class="footer-description">
                        Solusi terdepan untuk manajemen dokumentasi statistik yang efisien 
                        dan terintegrasi. Memberikan kemudahan akses dan pengelolaan data 
                        statistik untuk berbagai kebutuhan organisasi.
                    </p>
                </div>

                <div class="footer-links">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul>
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#about"><i class="fas fa-chevron-right"></i> About</a></li>
                        <li><a href="#document"><i class="fas fa-chevron-right"></i> Document</a></li>
                        <li><a href="#dashboard"><i class="fas fa-chevron-right"></i> Dashboard</a></li>
                    </ul>
                </div>

                <div class="footer-contact">
                    <h3 class="footer-heading">Kontak Informasi</h3>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span class="contact-label">Email</span>
                            <a href="mailto:info@logopds.com">info@logopds.com</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="contact-label">Phone</span>
                            <a href="tel:+622112345678">+62 21 1234 5678</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="contact-label">Location</span>
                            <span>Jakarta, Indonesia</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-globe"></i>
                        <div>
                            <span class="contact-label">Website</span>
                            <a href="https://www.logopds.com" target="_blank">www.logopds.com</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 Pengelolaan Dokumentasi Statistik. All rights reserved.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </footer>
    </section>

    <script>

        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.scrollTo(0, 0);

        const pageWrapper = document.querySelector('.page-wrapper');
        if (pageWrapper) {
            pageWrapper.style.opacity = '0';
            pageWrapper.style.transform = 'translateY(20px)';
            pageWrapper.style.transition = 'all 0.8s ease';
        }

        window.addEventListener('load', function() {
            if (pageWrapper) {
                pageWrapper.style.opacity = '1';
                pageWrapper.style.transform = 'translateY(0)';
            }
            window.scrollTo(0, 0);
        });

        document.querySelectorAll('.nav-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('data-target');
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        const ctaButton = document.querySelector('.cta-button');
        if (ctaButton) {
            ctaButton.addEventListener('click', function(e) {
                e.preventDefault();
                const infoSection = document.querySelector('#info');
                if (infoSection) {
                    infoSection.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        }

        let currentSlide = 0;
        const totalSlides = 3;
        const track = document.querySelector('.carousel-track');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dots = document.querySelectorAll('.carousel-dot');

        if (track && prevBtn && nextBtn) {
            function updateCarousel() {
                const offset = -currentSlide * (100 / totalSlides);
                track.style.transform = `translateX(${offset}%)`;
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });
                
                prevBtn.disabled = currentSlide === 0;
                nextBtn.disabled = currentSlide === totalSlides - 1;
            }

            prevBtn.addEventListener('click', function() {
                if (currentSlide > 0) {
                    currentSlide--;
                    updateCarousel();
                }
            });

            nextBtn.addEventListener('click', function() {
                if (currentSlide < totalSlides - 1) {
                    currentSlide++;
                    updateCarousel();
                }
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    currentSlide = index;
                    updateCarousel();
                });
            });

            let autoPlayInterval;
            
            function startAutoPlay() {
                autoPlayInterval = setInterval(function() {
                    if (currentSlide < totalSlides - 1) {
                        currentSlide++;
                    } else {
                        currentSlide = 0;
                    }
                    updateCarousel();
                }, 6000);
            }

            function stopAutoPlay() {
                clearInterval(autoPlayInterval);
            }

            startAutoPlay();

            const carouselContainer = document.querySelector('.carousel-container');
            if (carouselContainer) {
                carouselContainer.addEventListener('mouseenter', stopAutoPlay);
                carouselContainer.addEventListener('mouseleave', startAutoPlay);
            }

            updateCarousel();
        }

        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(76, 99, 210, 0.95)';
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.background = 'rgba(76, 99, 210, 0.9)';
                navbar.style.boxShadow = 'none';
            }
        });
    </script>
    @stack('scripts')
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            if (window.flatpickr && window.monthSelectPlugin) {

                const bulanInput = document.querySelector('#bulan');

                if (bulanInput) {
                    flatpickr(bulanInput, {
                        plugins: [
                            new monthSelectPlugin({
                                shorthand: true,
                                dateFormat: "Y-m",
                                altFormat: "F Y"
                            })
                        ]
                    });
                }

            }

        });
    </script>
</body>
</html>