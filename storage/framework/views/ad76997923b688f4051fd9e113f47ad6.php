
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanHome - Home Cleaning Service</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #263238;
            background: #f7fbfa;
            overflow-x: hidden;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: rgba(255,255,255,0.94);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            animation: slideDown 0.8s ease;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            color: #159b83;
            letter-spacing: -1px;
        }

        nav a {
            text-decoration: none;
            color: #444;
            margin-left: 23px;
            font-weight: 600;
            position: relative;
            transition: 0.3s;
        }

        nav a:not(.login-button)::after {
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            background: #159b83;
            left: 0;
            bottom: -7px;
            transition: width 0.3s;
        }

        nav a:hover {
            color: #159b83;
        }

        nav a:hover::after {
            width: 100%;
        }

        .nav-button {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            margin-left: 18px;
            transition: 0.3s;
        }

        .nav-button:hover {
            background: #c0392b;
            transform: translateY(-3px);
        }

        .login-button {
            background: #159b83;
            color: white;
            padding: 10px 18px;
            border-radius: 25px;
        }

        /* HERO */
        .hero {
            min-height: 530px;
            padding: 120px 10%;
            display: flex;
            align-items: center;
            background: linear-gradient(
                -45deg,
                #d9f5ed,
                #effcf7,
                #c7eee2,
                #f4fbf8
            );
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            position: relative;
            overflow: hidden;
        }

        .hero::before,
        .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(21,155,131,0.09);
            animation: float 7s ease-in-out infinite;
        }

        .hero::before {
            width: 280px;
            height: 280px;
            right: 10%;
            top: 50px;
        }

        .hero::after {
            width: 150px;
            height: 150px;
            right: 30%;
            bottom: 20px;
            animation-delay: 2s;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeUp 1s ease both;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            max-width: 700px;
            line-height: 1.15;
            margin-bottom: 22px;
            color: #263238;
        }

        .hero p {
            font-size: 18px;
            color: #60716d;
            margin-bottom: 32px;
            line-height: 1.7;
            max-width: 750px;
        }

        .btn {
            display: inline-block;
            background: #159b83;
            color: white;
            padding: 16px 29px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 8px 20px rgba(21,155,131,0.2);
            transition: 0.35s;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-5px) scale(1.03);
            background: #087e69;
            box-shadow: 0 12px 28px rgba(21,155,131,0.3);
        }

        /* SECTION */
        section {
            padding: 85px 8%;
            text-align: center;
        }

        .section-label {
            color: #159b83;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 13px;
            margin-bottom: 12px;
        }

        h2 {
            font-size: 34px;
            margin-bottom: 16px;
        }

        .section-desc {
            color: #71817d;
            line-height: 1.7;
        }

        /* SERVICE CARDS */
        .cards {
            display: flex;
            gap: 25px;
            margin-top: 45px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1;
            min-width: 230px;
            background: white;
            padding: 38px 28px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            transition: transform 0.4s, box-shadow 0.4s;
            animation: fadeUp 0.9s ease both;
        }

        .card:nth-child(2) {
            animation-delay: 0.15s;
        }

        .card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 18px 35px rgba(21,155,131,0.15);
        }

        .card-icon {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .card h3 {
            color: #159b83;
            margin-bottom: 15px;
            font-size: 21px;
        }

        .card p {
            color: #71817d;
            line-height: 1.7;
        }

        /* ABOUT */
        .about {
            background: linear-gradient(120deg, #eaf7f3, #d9f5ed);
        }

        .about p {
            max-width: 750px;
            margin: auto;
            line-height: 1.9;
            color: #60716d;
        }

        /* CTA */
        .cta {
            background: white;
        }

        .cta h2 {
            color: #263238;
        }

        .cta p {
            color: #71817d;
            margin-bottom: 28px;
        }

        /* FOOTER */
        footer {
            background: #173e38;
            color: white;
            text-align: center;
            padding: 30px;
            line-height: 1.8;
        }

        /* ANIMATIONS */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-25px) rotate(10deg);
            }
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* RESPONSIVE */
        @media(max-width: 750px) {
            nav {
                flex-direction: column;
                gap: 20px;
                padding: 18px 5%;
            }

            nav a {
                margin: 0 7px;
                font-size: 13px;
            }

            .nav-button {
                margin: 10px 0 0;
            }

            .hero {
                padding: 90px 8%;
                min-height: 450px;
            }

            .hero h1 {
                font-size: 38px;
            }

            section {
                padding: 65px 6%;
            }

            h2 {
                font-size: 28px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">CleanHome.</div>

    <div>
        <a href="<?php echo e(route('home')); ?>">Beranda</a>
        <a href="#layanan">Layanan</a>
        <a href="#tentang">Tentang</a>
        <a href="<?php echo e(route('booking.index')); ?>">Pemesanan</a>

        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>

            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-button">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="login-button">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="hero">
    <div class="hero-content">
        <h1>Rumah Bersih, Nyaman, dan Bebas Repot!</h1>
        <p>
            Solusi jasa kebersihan rumah profesional untuk menciptakan
            hunian yang lebih sehat dan nyaman.
        </p>
        <a class="btn" href="<?php echo e(route('booking.index')); ?>">
            Pesan Layanan Sekarang →
        </a>
    </div>
</div>

<section id="layanan">
    <div class="section-label">Layanan Kami</div>
    <h2>Solusi Kebersihan untuk Hunian Anda</h2>
    <p class="section-desc">
        Pilih layanan kebersihan sesuai kebutuhan hunian Anda.
    </p>

    <div class="cards">
        <div class="card">
            <div class="card-icon">🧹</div>
            <h3>General Cleaning</h3>
            <p>
                Layanan pembersihan rutin untuk menjaga rumah
                tetap bersih dan rapi.
            </p>
        </div>

        <div class="card">
            <div class="card-icon">✨</div>
            <h3>Deep Cleaning</h3>
            <p>
                Pembersihan menyeluruh untuk area rumah
                yang membutuhkan perhatian ekstra.
            </p>
        </div>

        <div class="card">
            <div class="card-icon">🏠</div>
            <h3>Cleaning Hunian</h3>
            <p>
                Layanan kebersihan untuk rumah,
                apartemen, maupun tempat kost.
            </p>
        </div>
    </div>
</section>

<section class="about" id="tentang">
    <div class="section-label">Tentang Kami</div>
    <h2>Mengenal CleanHome</h2>
    <p>
        CleanHome hadir untuk membantu Anda mendapatkan lingkungan
        hunian yang bersih, sehat, dan nyaman melalui layanan
        pembersihan yang praktis dan profesional.
    </p>
</section>

<section class="cta">
    <div class="section-label">Mulai Sekarang</div>
    <h2>Siap Membuat Rumah Lebih Bersih?</h2>
    <p>Jadwalkan layanan kebersihan Anda sekarang.</p>
    <a class="btn" href="<?php echo e(route('booking.index')); ?>">
        Mulai Pemesanan →
    </a>
</section>

<footer>
    <p><strong>CleanHome.</strong></p>
    <p>&copy; 2026 CleanHome. Home Cleaning Service.</p>
</footer>

</body>
</html>
<?php /**PATH C:\xampp_baru\htdocs\pbo-laravel-21-homecleaning\homecleaning-baru\resources\views/welcome.blade.php ENDPATH**/ ?>