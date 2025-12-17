<?php
if (!function_exists('base_url')) {
    require_once '../includes/functions.php';
}

function is_active($page)
{
    if (!isset($_SERVER['PHP_SELF']))
        return '';
    $current = basename($_SERVER['PHP_SELF']);
    // Jika halaman tambah/edit berita, menu berita tetap aktif
    if (($page == 'posts.php') && ($current == 'posts-create.php' || $current == 'posts-edit.php')) {
        return 'text-nu-800 font-bold bg-white shadow-sm';
    }
    return ($current == $page) ? 'text-nu-800 font-bold bg-white shadow-sm' : 'text-gray-400 hover:text-nu-600 hover:bg-gray-50';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PC IPNU IPPNU</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nu: {
                            DEFAULT: '#0F7B3A',
                            50: '#F2FDF5',
                            100: '#E1FAE9',
                            600: '#0F7B3A',
                            800: '#064F24',
                            900: '#033819',
                        },
                        gray: {
                            50: '#F9FAFB',
                            100: '#F3F4F6',
                            400: '#9CA3AF',
                            800: '#1F2937',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-[#F8F9FD] font-sans text-gray-800 antialiased overflow-hidden">

    <div class="flex h-screen">

        <!-- SIDEBAR -->
        <aside
            class="w-[280px] bg-white flex flex-col justify-between flex-shrink-0 relative z-20 border-r border-gray-100 overflow-y-auto">
            <div class="p-8">
                <!-- Brand -->
                <a href="index.php" class="flex items-center gap-3 mb-10 group">
                    <div
                        class="w-8 h-8 rounded-full border-2 border-nu-600 flex items-center justify-center group-hover:bg-nu-600 group-hover:text-white transition">
                        <div class="w-4 h-4 bg-nu-600 rounded-full group-hover:bg-white"></div>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-gray-900">IPNU IPPNU</span>
                </a>

                <!-- MENU -->
                <div class="mb-8">
                    <p class="text-xs font-bold text-gray-300 uppercase tracking-widest mb-4 pl-3">Menu</p>
                    <nav class="space-y-2">
                        <!-- Dashboard -->
                        <a href="index.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('index.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-grid text-lg"></i>
                            <span class="text-sm">Dashboard</span>
                        </a>

                        <!-- Berita -->
                        <a href="posts.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('posts.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'posts.php' || basename($_SERVER['PHP_SELF']) == 'posts-create.php' || basename($_SERVER['PHP_SELF']) == 'posts-edit.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-newspaper text-lg"></i>
                            <span class="text-sm">Berita (Artikel)</span>
                        </a>

                        <!-- Kategori -->
                        <a href="categories.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('categories.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'categories.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-tags text-lg"></i>
                            <span class="text-sm">Kategori</span>
                        </a>

                        <!-- Kegiatan -->
                        <a href="events.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('events.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'events.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-calendar4 text-lg"></i>
                            <span class="text-sm">Kegiatan</span>
                        </a>

                        <!-- Galeri -->
                        <a href="galleries.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('galleries.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'galleries.php' || basename($_SERVER['PHP_SELF']) == 'galleries-manage.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-images text-lg"></i>
                            <span class="text-sm">Galeri Foto</span>
                        </a>

                        <!-- Pages / Profil -->
                        <a href="pages.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('pages.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'pages.php' || basename($_SERVER['PHP_SELF']) == 'pages-edit.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-file-earmark-text text-lg"></i>
                            <span class="text-sm">Halaman & Profil</span>
                        </a>

                        <!-- Quotes -->
                        <a href="quotes.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('quotes.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'quotes.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-chat-quote text-lg"></i>
                            <span class="text-sm">Quotes / Opini</span>
                        </a>

                        <!-- Team -->
                        <a href="users.php"
                            class="relative flex items-center gap-4 px-3 py-3 rounded-xl transition-all <?= is_active('users.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'users.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-people text-lg"></i>
                            <span class="text-sm">Tim Redaksi</span>
                        </a>
                    </nav>
                </div>

                <!-- GENERAL -->
                <div>
                    <p class="text-xs font-bold text-gray-300 uppercase tracking-widest mb-4 pl-3">General</p>
                    <nav class="space-y-2">
                        <a href="settings.php"
                            class="relative flex items-center gap-4 px-3 py-2 text-gray-400 hover:text-nu-600 transition-all min-w-0 <?= is_active('settings.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'settings.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-gear text-lg"></i>
                            <span class="text-sm">Settings</span>
                        </a>
                        <a href="profile.php"
                            class="relative flex items-center gap-4 px-3 py-2 text-gray-400 hover:text-nu-600 transition-all min-w-0 <?= is_active('profile.php') ?>">
                            <?php if (basename($_SERVER['PHP_SELF']) == 'profile.php'): ?>
                                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-nu-800 rounded-r-lg"></div>
                            <?php endif; ?>
                            <i class="bi bi-person-circle text-lg"></i>
                            <span class="text-sm">Profile Saya</span>
                        </a>
                        <a href="logout.php"
                            class="flex items-center gap-4 px-3 py-2 text-gray-400 hover:text-red-600 transition-all">
                            <i class="bi bi-box-arrow-right text-lg"></i>
                            <span class="text-sm">Logout</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Bottom Card -->
            <div class="px-6 pb-8">
                <div class="bg-black text-white rounded-3xl p-6 relative overflow-hidden group cursor-pointer"
                    onclick="window.open('../', '_blank')">
                    <div class="relative z-10">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mb-4 text-xl">
                            <i class="bi bi-globe"></i>
                        </div>
                        <h4 class="font-bold mb-1">Lihat Website</h4>
                        <p class="text-[10px] text-gray-400 mb-4">Cek tampilan publik.</p>
                        <button
                            class="w-full bg-nu-600 py-2 rounded-xl text-xs font-bold hover:bg-nu-500 transition">Visit
                            Now</button>
                    </div>
                    <!-- Abstract Circles -->
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-nu-800/50 rounded-full blur-xl"></div>
                    <div class="absolute top-0 right-0 w-16 h-16 bg-nu-600/30 rounded-full blur-lg"></div>
                </div>
            </div>
        </aside>

        <!-- CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#F8F9FD]">

            <!-- TOPBAR -->
            <header class="flex items-center justify-between px-10 py-6">
                <!-- Search -->
                <form action="posts.php" method="GET"
                    class="bg-white rounded-full px-5 py-3 flex items-center w-[400px] shadow-sm focus-within:ring-2 focus-within:ring-nu-600/20 transition">
                    <i class="bi bi-search text-gray-400 mr-3"></i>
                    <input type="text" name="search" placeholder="Cari Artikel / Berita..."
                        class="bg-transparent border-none outline-none text-sm w-full font-medium placeholder-gray-400">
                    <span
                        class="text-xs bg-gray-100 text-gray-400 px-2 py-1 rounded border border-gray-200 font-bold hidden md:block">Enter</span>
                </form>

                <!-- Right Actions -->
                <div class="flex items-center gap-4">
                    <button onclick="alert('Belum ada pesan masuk.')"
                        class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-400 hover:text-nu-600 transition">
                        <i class="bi bi-envelope"></i>
                    </button>
                    <!-- Notifications Logic -->
                    <?php
                    $notif_count = 0;
                    if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin', 'editor'])) {
                        $n_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts WHERE status = 'pending'");
                        $notif_count = mysqli_fetch_assoc($n_res)['total'];
                    }
                    ?>
                    <button
                        onclick="<?= $notif_count > 0 ? "window.location='posts.php?status=pending'" : "alert('Tidak ada notifikasi baru.')" ?>"
                        class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-400 hover:text-nu-600 transition relative">
                        <i class="bi bi-bell"></i>
                        <?php if ($notif_count > 0): ?>
                            <span
                                class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-white animate-pulse"></span>
                        <?php endif; ?>
                    </button>

                    <!-- Profile -->
                    <?php
                    // Fetch fresh user data
                    $uid_header = $_SESSION['user_id'];
                    $u_header = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name, role, image FROM users WHERE id = $uid_header"));
                    $u_img = $u_header['image'] ? base_url($u_header['image']) : "https://ui-avatars.com/api/?name=" . urlencode($u_header['name']) . "&background=random";
                    ?>
                    <div class="flex items-center gap-3 ml-4 cursor-pointer" onclick="window.location='profile.php'">
                        <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white shadow-sm">
                            <img src="<?= $u_img ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="text-sm hidden md:block">
                            <p class="font-bold text-gray-900 leading-none"><?= $u_header['name'] ?></p>
                            <p class="text-[11px] text-gray-400 mt-0.5 capitalize">
                                <?= $u_header['role'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- MAIN SCROLLABLE -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto px-10 pb-10">