
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Home Cleaning</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f5fa;
        }

        header {
            background: #1765a5;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            padding: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #0001;
        }

        .card h3 {
            color: #1765a5;
        }

        .logout {
            background: #e74c3c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            color: #1765a5;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h2>HOME CLEANING</h2>

    <form action="<?php echo e(route('logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button class="logout" type="submit">Logout</button>
    </form>
</header>

<div class="container">
    <h2>Dashboard</h2>
    <p>Selamat datang, <?php echo e(Auth::user()->name); ?>!</p>

    <div class="cards">
        <div class="card">
            <h3>Booking</h3>
            <p>Kelola pemesanan layanan cleaning.</p>
            <a href="<?php echo e(route('booking.index')); ?>">Lihat Booking</a>
        </div>

        <div class="card">
            <h3>Layanan</h3>
            <p>Informasi paket layanan Home Cleaning.</p>
        </div>

        <div class="card">
            <h3>Customer</h3>
            <p>Informasi pelanggan.</p>
        </div>

        <div class="card">
            <h3>Pembayaran</h3>
            <p>Informasi pembayaran pelanggan.</p>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\xampp_baru\htdocs\pbo-laravel-21-homecleaning\homecleaning-baru\resources\views/dashboard.blade.php ENDPATH**/ ?>