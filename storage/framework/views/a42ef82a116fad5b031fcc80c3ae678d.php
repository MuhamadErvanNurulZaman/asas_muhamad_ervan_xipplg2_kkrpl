
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login PPLG</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #e3fafa;
            font-family: Arial, sans-serif;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 350px;
            max-width: calc(100% - 30px);
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .login-card h4 {
            text-align: center;
            color: #00b5c4;
            margin-bottom: 10px;
            font-size: 22px;
        }

        .login-card h5 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        .form-group input {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #00b5c4;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: #00b5c4;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #0095a3;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #ffe5e5;
            color: #b42318;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h4>PPLG</h4>
        <h5>LOGIN</h5>

        <!-- Pesan error login -->
        <?php if($errors->any()): ?>
            <div class="alert" role="alert">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" action="<?php echo e(route('proses_login')); ?>">
            <?php echo csrf_field(); ?>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Masukkan email"
                    value="<?php echo e(old('email')); ?>"
                    required
                >
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <!-- Tombol Masuk -->
            <button type="submit" class="btn-login">
                Masuk
            </button>

        </form>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\laravel_asa_muhamad_ervan_xipplg2_kkrpl\resources\views/login.blade.php ENDPATH**/ ?>