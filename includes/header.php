<?php
// Helper active menu
function is_nav_active($page)
{
    if (!isset($_SERVER['PHP_SELF']))
        return '';
    $current = basename($_SERVER['PHP_SELF']);
    // Jika halaman detail berita, menu berita juga aktif
    if ($page == 'berita.php' && $current == 'detail.php')
        return 'text-nu-600 font-bold';

    return ($current == $page) ? 'text-nu-600 font-bold' : 'text-gray-600 hover:text-nu-600';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_setting('site_name') ?> - Pelajar NU Terdepan</title>

    <!-- Meta SEO -->
    <meta name="description" content="<?= get_setting('site_description') ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nu: {
                            DEFAULT: '#0F7B3A', // HIJAU NU ORIGINAL
                            50: '#F2FDF5',
                            100: '#E1FAE9',
                            400: '#34D399', // Aksen muda
                            600: '#0F7B3A', // Primary
                            700: '#0B632D',
                            800: '#064F24',
                            900: '#033819',
                        },
                        gold: {
                            DEFAULT: '#D4AF37',
                            light: '#F4D03F',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans text-gray-800 antialiased selection:bg-nu-100 selection:text-nu-800">

    <!-- TOP BAR -->
    <div class="bg-nu-900 text-white py-2 text-xs border-b border-nu-800">
        <div class="container mx-auto px-4 lg:px-12 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-2 opacity-80"><i class="bi bi-calendar-event"></i>
                    <?= date('l, d F Y') ?></span>
                <span class="hidden md:flex items-center gap-2 opacity-80"><i class="bi bi-geo-alt"></i>
                    <?= get_setting('contact_address') ?></span>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex gap-3 pr-4 border-r border-nu-700">
                    <a href="<?= get_setting('social_facebook') ?>" class="hover:text-gold transition"><i
                            class="bi bi-facebook"></i></a>
                    <a href="<?= get_setting('social_instagram') ?>" class="hover:text-gold transition"><i
                            class="bi bi-instagram"></i></a>
                    <a href="<?= get_setting('social_youtube') ?>" class="hover:text-gold transition"><i
                            class="bi bi-youtube"></i></a>
                    <a href="<?= get_setting('social_tiktok') ?>" class="hover:text-gold transition"><i
                            class="bi bi-tiktok"></i></a>
                </div>

            </div>
        </div>
    </div>

    <!-- HEADER / LOGO -->
    <header class="bg-white sticky top-0 z-50 shadow-sm border-b border-gray-100/50 backdrop-blur-md bg-white/95">
        <div class="container mx-auto px-4 lg:px-12">
            <div class="flex items-center justify-between h-20">

                <!-- Logo Brand -->
                <a href="index.php" class="flex items-center gap-3 group">
                    <img src="<?= base_url(get_setting('logo_ipnu')) ?>" alt="Logo IPNU"
                        class="h-10 w-auto drop-shadow-sm group-hover:scale-110 transition-transform duration-300">
                    <img src="<?= base_url(get_setting('logo_ippnu')) ?>" alt="Logo IPPNU"
                        class="h-10 w-auto drop-shadow-sm group-hover:scale-110 transition-transform duration-300">
                    <div class="hidden md:block ml-2">
                        <h1
                            class="font-bold text-xl leading-none tracking-tight text-gray-900 group-hover:text-nu-600 transition-colors">
                            <?= get_setting('site_name') ?>
                        </h1>
                        <p class="text-xs font-medium text-nu-600 tracking-widest uppercase mt-0.5">Kabupaten Boyolali
                        </p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="index.php"
                        class="text-sm font-medium transition-colors <?= is_nav_active('index.php') ?>">Beranda</a>
                    <a href="berita.php"
                        class="text-sm font-medium transition-colors <?= is_nav_active('berita.php') ?>">Berita &
                        Opini</a>
                    <a href="kegiatan.php"
                        class="text-sm font-medium transition-colors <?= is_nav_active('kegiatan.php') ?>">Agenda</a>
                    <a href="galeri.php"
                        class="text-sm font-medium transition-colors <?= is_nav_active('galeri.php') ?>">Galeri</a>
                    <!-- Dropdown Profil -->
                    <div class="relative group h-20 flex items-center">
                        <button class="text-sm font-medium transition-colors text-gray-600 group-hover:text-nu-600 flex items-center gap-1 cursor-pointer">
                            Profil <i class="bi bi-chevron-down text-[10px] mt-0.5"></i>
                        </button>
                        <!-- Dropdown Content -->
                        <div class="absolute top-16 left-0 w-56 bg-white rounded-xl shadow-xl border border-gray-100 p-2 invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 transform z-50">
                            <a href="page.php?slug=sejarah" class="block px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-nu-50 hover:text-nu-600 transition">Sejarah</a>
                            <a href="page.php?slug=visi-misi" class="block px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-nu-50 hover:text-nu-600 transition">Visi & Misi</a>
                            <a href="page.php?slug=struktur-organisasi" class="block px-4 py-2.5 rounded-lg text-sm text-gray-600 hover:bg-nu-50 hover:text-nu-600 transition">Struktur Organisasi</a>
                        </div>
                    </div>
                    <a href="#"
                        class="px-5 py-2.5 bg-nu-600 text-white rounded-full text-sm font-bold shadow-lg shadow-green-700/30 hover:bg-nu-700 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                        Gabung Kami
                    </a>
                </nav>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-2xl text-gray-700">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </header>