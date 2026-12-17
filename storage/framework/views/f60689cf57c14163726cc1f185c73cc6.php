
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Home Cleaning</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eaf3ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-box {
            background: white;
            padding: 35px;
            width: 330px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #0002;
        }
        h2 { text-align: center; color: #1765a5; }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #1765a5;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .error { color: red; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>HOME CLEANING</h2>
        <p style="text-align:center">Silakan Login</p>

        <?php if($errors->any()): ?>
            <p class="error"><?php echo e($errors->first()); ?></p>
        <?php endif; ?>

        <form action="<?php echo e(route('login.process')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <input type="email" name="email"
                placeholder="Email" value="<?php echo e(old('email')); ?>" required>

            <input type="password" name="password"
                placeholder="Password" required>

            <button type="submit">LOGIN</button>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\xampp_baru\htdocs\pbo-laravel-21-homecleaning\homecleaning-baru\resources\views/auth/login.blade.php ENDPATH**/ ?>