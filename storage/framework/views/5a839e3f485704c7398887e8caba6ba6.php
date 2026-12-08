
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Profil Jurusan PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #e1faff;
            min-height: 100vh;
        }

        /* NAVBAR */
        header {
            width: 100%;
            height: 75px;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: bold;
            font-size: 25px;
        }

        /* LOGO GAMBAR */
        .logo-icon {
            width: 45px;
            height: 45px;
            object-fit: contain;
            display: block;
        }

        nav {
            display: flex;
            gap: 35px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a.active {
            color: #00b9c9;
        }

        nav a:hover {
            color: #00b9c9;
        }

        /* BANNER */
        .hero {
            width: 100%;
            min-height: 380px;
            background-color: #08b5c5;
            padding: 50px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero-text {
            width: 60%;
            color: black;
        }

        .hero-text h1 {
            font-size: 42px;
            line-height: 1.3;
            margin-bottom: 30px;
        }

        .hero-text p {
            font-size: 19px;
            line-height: 1.6;
        }

        .hero img {
            width: 35%;
            max-width: 350px;
            object-fit: contain;
        }

        /* BAGIAN LAB */
        .labs {
            max-width: 1200px;
            margin: 0 auto;
            padding: 70px 30px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 35px;
        }

        /* CARD LAB */
        .lab-card {
            background-color: white;
            min-height: 260px;
            border-radius: 18px;
            box-shadow: 0 5px 8px rgba(0, 0, 0, 0.2);
            padding: 35px 30px;
            transition: 0.3s;
        }

        .lab-card:hover {
            transform: translateY(-5px);
        }

        /* ICON KOMPUTER */
        .computer {
            width: 85px;
            height: 55px;
            background-color: #0754ae;
            border-radius: 8px;
            margin: 0 auto 45px;
            position: relative;
        }

        .computer::before {
            content: "";
            position: absolute;
            width: 18px;
            height: 10px;
            background-color: #0754ae;
            bottom: -10px;
            left: 33px;
        }

        .computer::after {
            content: "";
            position: absolute;
            width: 40px;
            height: 6px;
            background-color: #0754ae;
            border-radius: 5px;
            bottom: -15px;
            left: 23px;
        }

        .lab-card h3 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .lab-card p {
            font-size: 16px;
            line-height: 1.6;
        }

        /* TABLET */
        @media (max-width: 768px) {
            header {
                height: 60px;
                padding: 0 5%;
            }

            .logo {
                font-size: 20px;
            }

            .logo-icon {
                width: 38px;
                height: 38px;
            }

            nav {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
            }

            .hero {
                min-height: 280px;
                padding: 35px 5%;
            }

            .hero-text h1 {
                font-size: 30px;
            }

            .hero-text p {
                font-size: 15px;
            }

            .hero img {
                width: 35%;
            }

            .labs {
                padding: 40px 25px;
                gap: 20px;
            }

            .lab-card {
                min-height: 220px;
                padding: 25px 20px;
            }
        }

        /* HP */
        @media (max-width: 480px) {
            header {
                height: 50px;
                padding: 0 12px;
            }

            .logo {
                font-size: 15px;
                gap: 6px;
            }

            .logo-icon {
                width: 30px;
                height: 30px;
            }

            nav {
                gap: 10px;
            }

            nav a {
                font-size: 10px;
            }

            .hero {
                min-height: 188px;
                padding: 13px 8px;
            }

            .hero-text {
                width: 65%;
            }

            .hero-text h1 {
                font-size: 20px;
                line-height: 24px;
                margin-bottom: 30px;
            }

            .hero-text p {
                font-size: 12px;
                line-height: 15px;
            }

            .hero img {
                width: 38%;
            }

            .labs {
                padding: 65px 20px 50px;
                grid-template-columns: repeat(2, 1fr);
                gap: 25px 7px;
            }

            .lab-card {
                min-height: 185px;
                padding: 30px 18px 15px;
                border-radius: 13px;
            }

            .computer {
                width: 54px;
                height: 35px;
                margin-bottom: 42px;
                border-radius: 5px;
            }

            .computer::before {
                width: 12px;
                height: 7px;
                bottom: -7px;
                left: 21px;
            }

            .computer::after {
                width: 27px;
                height: 4px;
                bottom: -10px;
                left: 13px;
            }

            .lab-card h3 {
                font-size: 12px;
                margin-bottom: 15px;
            }

            .lab-card p {
                font-size: 12px;
                line-height: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="logo">
            <img
                src="<?php echo e(asset('images/logorpl.png')); ?>"
                alt="Logo PPLG"
                class="logo-icon"
            >
            <span>PPLG</span>
        </div>

        
<nav>
    <a href="<?php echo e(route('dashboard')); ?>"
   class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
    Dashboard
</a>

<a href="<?php echo e(route('data_guru')); ?>"
   class="<?php echo e(request()->routeIs('data_guru') ? 'active' : ''); ?>">
    Data Guru
</a>

<a href="<?php echo e(route('about')); ?>"
   class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">
    About
</a>
</nav>

    </header>

    <!-- BANNER -->
    <section class="hero">
        <div class="hero-text">
            <h1>
                Selamat Datang di<br>
                Web Profil Jurusan PPLG
            </h1>

            <p>
                Menyiapkan Generasi unggul di
                Bidang Teknologi Perangkat
                Lunak Dan Game
            </p>
        </div>

        <img
            src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png"
            alt="Ilustrasi komputer"
        >
    </section>

    <!-- DAFTAR LAB -->
    <section class="labs">

        <div class="lab-card">
            <div class="computer"></div>
            <h3>Lab 1</h3>
            <p>Lab ini digunakan untuk belajar software</p>
        </div>

        <div class="lab-card">
            <div class="computer"></div>
            <h3>Lab 2</h3>
            <p>Lab ini digunakan untuk belajar software</p>
        </div>

        <div class="lab-card">
            <div class="computer"></div>
            <h3>Lab 3</h3>
            <p>Lab ini digunakan untuk belajar software</p>
        </div>

        <div class="lab-card">
            <div class="computer"></div>
            <h3>Lab 4</h3>
            <p>Lab ini digunakan untuk belajar Android dan Game</p>
        </div>

    </section>

</body>
</html>
<?php /**PATH C:\laragon\www\laravel_asa_muhamad_ervan_xipplg2_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>