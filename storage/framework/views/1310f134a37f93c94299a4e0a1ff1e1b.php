<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - PPLG</title>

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
            color: black;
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

        /* TAMBAHAN TOMBOL LOGOUT */
        .logout-form {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .btn-logout {
            background-color: #e53935;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background-color: #c62828;
        }

        /* KONTEN PROFIL */
        main {
            min-height: calc(100vh - 75px);
            padding: 60px 8% 80px;
        }

        h1 {
            text-align: center;
            font-size: 42px;
            margin-bottom: 150px;
        }

        .profile-container {
            position: relative;
            max-width: 700px;
            margin: 0 auto;
        }

        /* FOTO PROFIL */
        .profile-photo {
            width: 180px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            position: absolute;
            top: -105px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1;
        }

        /* KARTU PROFIL */
        .profile-card {
            background-color: white;
            border: 2px solid #16a9e9;
            border-radius: 3px;
            box-shadow: 0 5px 8px rgba(0, 0, 0, 0.15);
            padding: 65px 35px 35px;
            min-height: 350px;
        }

        .profile-card h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
        }

        /* LABEL KELAS */
        .class-badge {
            display: block;
            width: 125px;
            margin: 0 auto 25px;
            padding: 7px 12px;
            background-color: #08b5c5;
            color: black;
            border-radius: 20px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        /* DESKRIPSI */
        .description {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        /* KONTAK */
        .contact {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 12px 0;
            font-size: 16px;
        }

        .contact img {
            width: 30px;
            height: 30px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .contact a {
            color: black;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .contact a:hover {
            color: #00b9c9;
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

            main {
                min-height: calc(100vh - 60px);
                padding: 45px 5% 60px;
            }

            h1 {
                font-size: 30px;
                margin-bottom: 125px;
            }

            .profile-photo {
                width: 150px;
                height: 125px;
                top: -85px;
            }

            .profile-card {
                padding: 55px 25px 30px;
            }

            .profile-card h2 {
                font-size: 17px;
            }

            .description {
                font-size: 15px;
            }

            .contact {
                font-size: 14px;
            }
        }

        /* HP - SAMA DENGAN DASHBOARD */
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

            /* TAMBAHAN RESPONSIF TOMBOL LOGOUT */
            .btn-logout {
                padding: 6px 8px;
                font-size: 10px;
            }

            main {
                min-height: calc(100vh - 50px);
                padding: 60px 10px 50px;
            }

            h1 {
                font-size: 25px;
                margin-bottom: 145px;
            }

            .profile-container {
                width: 100%;
                max-width: 400px;
            }

            .profile-photo {
                width: 132px;
                height: 110px;
                top: -82px;
            }

            .profile-card {
                padding: 53px 10px 30px;
                min-height: 278px;
            }

            .profile-card h2 {
                font-size: 13px;
                margin-bottom: 14px;
            }

            .class-badge {
                width: 82px;
                padding: 4px 8px;
                font-size: 10px;
                margin-bottom: 14px;
            }

            .description {
                font-size: 12px;
                line-height: 1.35;
                margin-bottom: 15px;
            }

            .contact {
                gap: 12px;
                margin: 8px 5px;
                font-size: 12px;
            }

            .contact img {
                width: 24px;
                height: 24px;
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

            <!-- TOMBOL LOGOUT -->
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </nav>

    </header>

    <!-- KONTEN PROFIL -->
    <main>
        <h1>PROFIL</h1>

        <section class="profile-container">

            <img
                src="<?php echo e(asset('images/logolaki.png')); ?>"
                alt="Foto Profil"
                class="profile-photo"
            >

            <div class="profile-card">

                <h2>MUHAMAD ERVAN NURUL ZAMAN</h2>

                <span class="class-badge">XI PPLG 2</span>

                <p class="description">
                    Siswa jurusan PPLG yang memiliki minat di bidang
                    pengembangan web, perancangan basis data, dan desain
                    antarmuka pengguna (UI/UX). Berperan dalam perancangan
                    struktur data dan tampilan web profil jurusan.
                </p>

                <!-- EMAIL -->
                <div class="contact">
                    <img
                        src="https://cdn-icons-png.flaticon.com/512/732/732200.png"
                        alt="Email"
                    >
                    <a href="mailto:ervan9223@gmail.com">
                        ervan9223@gmail.com
                    </a>
                </div>

                <!-- WHATSAPP -->
                <div class="contact">
                    <img
                        src="https://cdn-icons-png.flaticon.com/512/3670/3670051.png"
                        alt="WhatsApp"
                    >
                    <a href="https://wa.me/6289592456754">
                        089592456754
                    </a>
                </div>

            </div>
        </section>
    </main>

</body>
</html>
```<?php /**PATH C:\laragon\www\laravel_asa_muhamad_ervan_xipplg2_kkrpl\resources\views/about.blade.php ENDPATH**/ ?>