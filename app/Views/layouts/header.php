<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $titulo ?? APP_NOMBRE ?></title>

        <!-- Favicon -->
    <link rel="icon" href="<?= URL ?>/img/icono.png" type="image/x-icon">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS -->
    <link rel="stylesheet"
        href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    <!-- Swiper -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <script>
        tailwind.config = {
            theme: {

                extend: {

                    fontFamily: {

                        sans: ['Poppins', 'sans-serif']

                    },

                    colors: {

                        principal: '#11771E',

                        secundario: '#0B5E16',

                        claro: '#F8FAFC',

                        oscuro: '#1E293B',

                        gris: '#64748B'

                    },

                    boxShadow: {

                        card: '0 15px 40px rgba(0,0,0,.08)',

                        navbar: '0 5px 30px rgba(0,0,0,.08)'

                    }

                }

            }

        }
    </script>

</head>

<body class="bg-white text-slate-700 antialiased">