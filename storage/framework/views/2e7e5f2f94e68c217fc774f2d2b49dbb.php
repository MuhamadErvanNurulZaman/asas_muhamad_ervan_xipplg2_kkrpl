<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - PPLG</title>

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

        /* NAVBAR - SAMA DENGAN DASHBOARD */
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
            color: black;
        }

        .logo img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            display: block;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a.active,
        nav a:hover {
            color: #00b9c9;
        }

        /* JUDUL */
        .judul {
            text-align: center;
            margin: 60px 20px 40px;
        }

        .judul h1 {
            font-size: 36px;
            color: #111;
        }

        /* DAFTAR GURU */
        .daftar-guru {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px 70px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px;
        }

        /* KARTU GURU */
        .kartu-guru {
            min-height: 300px;
            padding: 35px 30px;
            background-color: white;
            border-radius: 18px;
            box-shadow: 0 5px 8px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: 0.3s;
        }

        .kartu-guru:hover {
            transform: translateY(-5px);
        }

        /* FOTO GURU */
        .foto-guru {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .kartu-guru h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #111;
        }

        .nip {
            font-size: 16px;
            margin-bottom: 25px;
            overflow-wrap: anywhere;
        }

        /* TOMBOL MAPEL */
        .mapel {
            margin-top: auto;
            min-width: 125px;
            padding: 9px 20px;
            background-color: #08b5c5;
            color: black;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border-radius: 20px;
            transition: 0.3s;
        }

        .mapel:hover {
            background-color: #0799a8;
            color: white;
        }

        /* KARTU KELIMA DI TENGAH */
        .kartu-guru:last-child {
            grid-column: 1 / -1;
            width: calc((100% - 35px) / 2);
            justify-self: center;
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

            .logo img {
                width: 38px;
                height: 38px;
            }

            nav {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
            }

            .judul {
                margin: 40px 15px 30px;
            }

            .judul h1 {
                font-size: 26px;
            }

            .daftar-guru {
                padding: 0 25px 40px;
                gap: 22px;
            }

            .kartu-guru {
                min-height: 260px;
                padding: 25px 20px;
            }

            .foto-guru {
                width: 95px;
                height: 95px;
            }

            .kartu-guru h3 {
                font-size: 16px;
            }

            .nip {
                font-size: 13px;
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

            .logo img {
                width: 30px;
                height: 30px;
            }

            nav {
                gap: 10px;
            }

            nav a {
                font-size: 10px;
            }

            .judul {
                margin: 48px 10px 25px;
            }

            .judul h1 {
                font-size: 16px;
            }

            .daftar-guru {
                padding: 0 12px 30px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 25px 12px;
            }

            .kartu-guru {
                min-height: 187px;
                padding: 20px 6px 17px;
                border-radius: 13px;
            }

            .foto-guru {
                width: 66px;
                height: 66px;
                margin-bottom: 10px;
            }

            .kartu-guru h3 {
                font-size: 10px;
                margin-bottom: 9px;
            }

            .nip {
                font-size: 9px;
                margin-bottom: 20px;
            }

            .mapel {
                min-width: 65px;
                padding: 5px 12px;
                font-size: 9px;
            }

            .kartu-guru:last-child {
                width: 50%;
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

    <!-- JUDUL -->
    <section class="judul">
        <h1>DAFTAR GURU &amp; MATA PELAJARAN</h1>
    </section>

    <!-- DAFTAR GURU -->
    <section class="daftar-guru">

        <!-- GURU 1 -->
        <div class="kartu-guru">
            <img
                src="<?php echo e(asset('images/logolaki.png')); ?>"
                alt="Foto Bintang"
                class="foto-guru"
            >
            <h3>BINTANG ANUGRAHING WIDHI</h3>
            <p class="nip">NIP : 198504122010011001</p>
            <a href="#" class="mapel">KK</a>
        </div>

        <!-- GURU 2 -->
        <div class="kartu-guru">
            <img
                src="<?php echo e(asset('images/logolaki.png')); ?>"
                alt="Foto Andi"
                class="foto-guru"
            >
            <h3>ANDI MOH PERMADI</h3>
            <p class="nip">NIP : 198504122010011002</p>
            <a href="#" class="mapel">KK</a>
        </div>

        <!-- GURU 3 -->
        <div class="kartu-guru">
            <img
                src="<?php echo e(asset('images/logolaki.png')); ?>"
                alt="Foto Deni Maulana"
                class="foto-guru"
            >
            <h3>DENI MAULANA</h3>
            <p class="nip">NIP : 198504122010011003</p>
            <a href="#" class="mapel">KK</a>
        </div>

        <!-- GURU 4 -->
        <div class="kartu-guru">
            <img
                src="<?php echo e(asset('images/logocewe.png')); ?>"
                alt="Foto Lisye Diana"
                class="foto-guru"
            >
            <h3>LISYE DIANA INGGRIANI</h3>
            <p class="nip">NIP : 198504122010011004</p>
            <a href="#" class="mapel">ANDROID</a>
        </div>

        <!-- GURU 5 -->
        <div class="kartu-guru">
            <img
                src="<?php echo e(asset('images/logocewe.png')); ?>"
                alt="Foto Suminar"
                class="foto-guru"
            >
            <h3>SUMINAR</h3>
            <p class="nip">NIP : 198504122010011005</p>
            <a href="#" class="mapel">KK</a>
        </div>

    </section>

</body>
</html><?php /**PATH C:\laragon\www\laravel_asa_muhamad_ervan_xipplg2_kkrpl\resources\views/data_guru.blade.php ENDPATH**/ ?>