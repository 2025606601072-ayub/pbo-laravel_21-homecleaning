
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanHome - Jasa Kebersihan</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f2f6fa;
            color: #263445;
        }

        header {
            background: #087e8b;
            color: white;
            padding: 25px 8%;
        }

        header h1 {
            font-size: 28px;
        }

        header p {
            margin-top: 7px;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 20px #00000010;
        }

        h2 {
            margin-bottom: 10px;
            color: #087e8b;
        }

        .description {
            color: #718096;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #087e8b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #066570;
        }

        .errors {
            background: #ffe5e5;
            color: #b42318;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .receipt {
            margin-top: 30px;
            padding: 22px;
            background: #e9f8f7;
            border: 1px solid #b9e5e1;
            border-radius: 10px;
        }

        .receipt h2 {
            margin-bottom: 18px;
        }

        .receipt p {
            margin: 10px 0;
        }

        .total {
            border-top: 1px dashed #087e8b;
            margin-top: 15px;
            padding-top: 15px;
            font-size: 21px;
            font-weight: bold;
            color: #087e8b;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #718096;
        }
    </style>
</head>

<body>

<header>
    <h1>CleanHome</h1>
    <p>Layanan Pemesanan Jasa Kebersihan Rumah</p>
</header>

<div class="container">

    <h2>Form Pemesanan</h2>
    <p class="description">
        Isi data berikut untuk memesan layanan kebersihan.
    </p>

    <?php if($errors->any()): ?>
        <div class="errors">
            <strong>Periksa kembali data kamu:</strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('booking.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="customer_name"
                value="<?php echo e(old('customer_name')); ?>"
                placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Jenis Hunian</label>
            <select name="housing" required>
                <option value="">Pilih jenis hunian</option>
                <option value="Rumah">Rumah</option>
                <option value="Apartemen">Apartemen</option>
                <option value="Kost">Kost</option>
            </select>
        </div>

        <div class="form-group">
            <label>Luas Area (m²)</label>
            <input type="number" name="area" min="1"
                placeholder="Contoh: 100" required>
        </div>

        <div class="form-group">
            <label>Paket Kebersihan</label>
            <select name="package" required>
                <option value="">Pilih paket</option>
                <option value="general">General Cleaning</option>
                <option value="deep">Deep Cleaning</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Petugas Cleaner</label>
            <input type="number" name="cleaners" min="1" max="10"
                placeholder="Contoh: 2" required>
        </div>

        <div class="form-group">
            <label>Jadwal Kunjungan</label>
            <input type="date" name="schedule"
                min="<?php echo e(date('Y-m-d')); ?>" required>
        </div>

        <button type="submit">Pesan Sekarang</button>
    </form>

    <?php if(isset($booking)): ?>
        <div class="receipt">
            <h2>Struk Pemesanan</h2>

            <p><strong>Nama:</strong> <?php echo e($booking['customer_name']); ?></p>
            <p><strong>Hunian:</strong> <?php echo e($booking['housing']); ?></p>
            <p><strong>Luas Area:</strong> <?php echo e($booking['area']); ?> m²</p>
            <p><strong>Paket:</strong> <?php echo e($packageName); ?></p>
            <p><strong>Petugas:</strong> <?php echo e($booking['cleaners']); ?> orang</p>
            <p><strong>Jadwal:</strong> <?php echo e($booking['schedule']); ?></p>

            <p class="total">
                Total Pembayaran:
                Rp <?php echo e(number_format($total, 0, ',', '.')); ?>

            </p>
        </div>
    <?php endif; ?>

</div>

<footer>
    &copy; <?php echo e(date('Y')); ?> CleanHome - Home Cleaning Service
</footer>

</body>
</html>
<?php /**PATH C:\xampp_baru\htdocs\pbo-laravel-21-homecleaning\homecleaning-baru\resources\views/booking.blade.php ENDPATH**/ ?>