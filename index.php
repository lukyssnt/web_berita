<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Queries (Sama seperti sebelumnya, hanya memastikan fetch data benar)
// 1. Fresh Stories (Terbaru 3)
$fresh_query = "SELECT posts.*, categories.name as category_name, users.name as author_name 
                FROM posts 
                JOIN categories ON posts.category_id = categories.id 
                JOIN users ON posts.user_id = users.id 
                WHERE status='published' ORDER BY created_at DESC LIMIT 3";
$fresh_news = mysqli_query($conn, $fresh_query);

// 2. Featured (Misal ID tertentu atau logic random for demo)
$featured_query = "SELECT posts.*, categories.name as category_name 
                   FROM posts 
                   JOIN categories ON posts.category_id = categories.id 
                   WHERE status='published' ORDER BY views DESC LIMIT 1";
$featured = mysqli_fetch_assoc(mysqli_query($conn, $featured_query));

// 3. Popular (Berdasarkan Views)
$pop_query = "SELECT * FROM posts WHERE status='published' ORDER BY views DESC LIMIT 4";
$pop_news = mysqli_query($conn, $pop_query);

// 4. Events
$event_query = "SELECT * FROM events ORDER BY event_date DESC LIMIT 3";
$events = mysqli_query($conn, $event_query);

// 5. Quotes
$quote_query = "SELECT * FROM quotes ORDER BY id DESC LIMIT 1";
$quote = mysqli_fetch_assoc(mysqli_query($conn, $quote_query));
?>

<!-- HERO SECTION: 3 Columns Grid (Portal Style) -->
<div class="container mx-auto px-4 lg:px-12 py-8 lg:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- LEFT: Fresh Stories (Col 3) -->
        <div class="lg:col-span-3 border-r border-gray-100 pr-0 lg:pr-8">
            <div class="flex items-center justify-between mb-6 border-b border-black pb-2">
                <h3 class="font-bold text-lg font-serif">Terkini</h3>
                <a href="berita.php"
                    class="text-xs font-bold text-nu-600 hover:text-nu-800 uppercase tracking-wider">Lihat Semua</a>
            </div>

            <div class="space-y-8">
                <?php while ($row = mysqli_fetch_assoc($fresh_news)): ?>
                    <article class="group">
                        <div
                            class="flex items-center gap-2 text-[10px] font-bold text-gray-400 mb-2 uppercase tracking-wider">
                            <span class="text-nu-600"><?= $row['category_name'] ?></span>
                            <span>&bull;</span>
                            <span><?= time_ago($row['created_at']) ?></span>
                        </div>
                        <h4 class="font-bold text-gray-900 leading-snug mb-2 group-hover:text-nu-600 transition-colors">
                            <a href="detail.php?slug=<?= $row['slug'] ?>"><?= $row['title'] ?></a>
                        </h4>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span class="font-medium">Oleh <?= $row['author_name'] ?></span>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- CENTER: Featured Main (Col 6) -->
        <div class="lg:col-span-6 px-0 lg:px-4">
            <?php if ($featured): ?>
                <article class="relative group h-full flex flex-col">
                    <div class="relative overflow-hidden rounded-2xl mb-4 shadow-sm w-full h-80 lg:h-96">
                        <?php if ($featured['image']): ?>
                            <img src="<?= $featured['image'] ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center"><i
                                    class="bi bi-image text-4xl text-gray-400"></i></div>
                        <?php endif; ?>
                        <span
                            class="absolute top-4 left-4 bg-nu-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                            <?= $featured['category_name'] ?>
                        </span>
                    </div>

                    <div class="text-center px-4">
                        <h2
                            class="text-3xl lg:text-4xl font-serif font-bold text-gray-900 leading-tight mb-4 group-hover:text-nu-600 transition-colors">
                            <a href="detail.php?slug=<?= $featured['slug'] ?>"><?= $featured['title'] ?></a>
                        </h2>
                        <p class="text-gray-500 text-sm lg:text-base leading-relaxed mb-4 line-clamp-3">
                            <?= potong_teks(strip_tags($featured['content']), 150) ?>
                        </p>
                        <a href="detail.php?slug=<?= $featured['slug'] ?>"
                            class="inline-block text-xs font-bold text-gray-400 uppercase tracking-widest hover:text-nu-600 transition border-b border-transparent hover:border-nu-600 pb-0.5">Baca
                            Selengkapnya</a>
                    </div>
                </article>
            <?php endif; ?>
        </div>

        <!-- RIGHT: Popular (Col 3) -->
        <div class="lg:col-span-3 border-l border-gray-100 pl-0 lg:pl-8">
            <div class="flex items-center justify-between mb-6 border-b border-black pb-2">
                <h3 class="font-bold text-lg font-serif">Populer</h3>
            </div>

            <div class="space-y-6">
                <?php $i = 1;
                while ($row = mysqli_fetch_assoc($pop_news)): ?>
                    <article class="flex gap-4 group cursor-pointer"
                        onclick="window.location='detail.php?slug=<?= $row['slug'] ?>'">
                        <span
                            class="text-3xl font-serif font-bold text-gray-200 group-hover:text-nu-400 transition-colors leading-none"><?= $i++ ?></span>
                        <div>
                            <h4
                                class="font-bold text-gray-900 text-sm leading-snug mb-1 group-hover:text-nu-600 transition-colors">
                                <?= $row['title'] ?>
                            </h4>
                            <span
                                class="text-[10px] text-gray-400 font-bold uppercase"><?= time_ago($row['created_at']) ?></span>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Widget Quote -->
            <?php if ($quote): ?>
                <div class="mt-12 bg-nu-50 p-6 rounded-2xl border border-nu-100 text-center relative">
                    <i class="bi bi-quote text-4xl text-nu-200 absolute top-2 left-4"></i>
                    <p class="text-nu-800 font-serif italic font-medium mb-4 relative z-10">"<?= $quote['content'] ?>"</p>
                    <div class="w-8 h-1 bg-nu-300 mx-auto mb-2 rounded-full"></div>
                    <span class="text-xs font-bold text-nu-600 uppercase tracking-widest"><?= $quote['author'] ?></span>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- SECTION: ACTIVITIES & EVENTS -->
<section class="bg-black py-16 text-white overflow-hidden relative">
    <!-- Abstract Bg -->
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-nu-900 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute bottom-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-gray-800 to-transparent">
    </div>

    <div class="container mx-auto px-4 lg:px-12 relative z-10">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="text-nu-400 font-bold tracking-widest uppercase text-xs mb-2 block">Agenda
                    Organisasi</span>
                <h2 class="text-3xl md:text-4xl font-serif font-bold">Kegiatan Terbaru</h2>
            </div>
            <a href="kegiatan.php"
                class="px-6 py-3 border border-gray-700 rounded-full text-sm font-bold hover:bg-white hover:text-black transition duration-300">Lihat
                Semua</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php while ($row = mysqli_fetch_assoc($events)):
                // Format tanggal day & month
                $date = strtotime($row['event_date']);
                $d = date('d', $date);
                $M = date('M', $date);
                ?>
                <div class="group cursor-pointer hover:-translate-y-2 transition-transform duration-500"
                    onclick="window.location='detail-kegiatan.php?id=<?= $row['id'] ?>'">
                    <div
                        class="relative h-64 bg-gray-900 rounded-2xl overflow-hidden mb-6 border border-gray-800 group-hover:border-nu-600 transition-colors">
                        <?php if ($row['image']): ?>
                            <img src="<?= base_url($row['image']) ?>"
                                class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-110 transition duration-700">
                        <?php else: ?>
                            <div class="flex items-center justify-center h-full text-gray-700"><i
                                    class="bi bi-calendar-range text-4xl opacity-50"></i></div>
                        <?php endif; ?>

                        <div
                            class="absolute top-4 left-4 bg-white/10 backdrop-blur border border-white/20 rounded-xl p-3 text-center min-w-[60px]">
                            <span class="block text-2xl font-bold text-white"><?= $d ?></span>
                            <span class="block text-[10px] font-bold text-nu-400 uppercase"><?= $M ?></span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold font-serif mb-2 leading-snug group-hover:text-nu-400 transition-colors">
                        <?= $row['title'] ?></h3>
                    <div class="flex items-center gap-4 text-xs text-gray-400">
                        <span class="flex items-center gap-1"><i class="bi bi-geo-alt"></i> <?= $row['location'] ?></span>
                        <span class="flex items-center gap-1 text-nu-400 font-bold group-hover:underline">Lihat Detail <i
                                class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- SECTION: LATEST GALLERY -->
<?php
// Query Gallery
$gal_query = "SELECT g.*, 
          (SELECT COUNT(*) FROM gallery_images WHERE gallery_id = g.id) as total_images,
          (SELECT image_path FROM gallery_images WHERE gallery_id = g.id ORDER BY id DESC LIMIT 1) as cover_image
          FROM galleries g ORDER BY created_at DESC LIMIT 4";
$galleries = mysqli_query($conn, $gal_query);
?>
<section class="py-16 bg-white border-t border-gray-100">
    <div class="container mx-auto px-4 lg:px-12">
        <div class="flex flex-col md:flex-row justify-between items-end mb-10">
            <div>
                <span class="text-nu-600 font-bold tracking-widest uppercase text-xs mb-2 block">Dokumentasi</span>
                <h2 class="text-3xl font-serif font-bold text-gray-900">Galeri Foto</h2>
            </div>
            <a href="galeri.php"
                class="text-sm font-bold text-gray-400 hover:text-nu-600 transition flex items-center gap-1">Lihat Semua
                Galeri <i class="bi bi-arrow-right"></i></a>
        </div>

        <?php if (mysqli_num_rows($galleries) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php while ($gal = mysqli_fetch_assoc($galleries)): ?>
                    <a href="detail-galeri.php?id=<?= $gal['id'] ?>"
                        class="group block relative rounded-2xl overflow-hidden aspect-square bg-gray-100">
                        <?php if ($gal['cover_image']): ?>
                            <img src="<?= base_url($gal['cover_image']) ?>"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-300"><i
                                    class="bi bi-images text-3xl"></i></div>
                        <?php endif; ?>

                        <!-- Overlay Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90 transition group-hover:opacity-100">
                        </div>

                        <!-- Content -->
                        <div class="absolute bottom-0 left-0 w-full p-4">
                            <div
                                class="bg-white/20 backdrop-blur w-fit px-2 py-0.5 rounded text-[10px] font-bold text-white mb-2 flex items-center gap-1">
                                <i class="bi bi-camera"></i> <?= $gal['total_images'] ?> Foto
                            </div>
                            <h4
                                class="text-white font-bold text-lg leading-tight line-clamp-2 mb-1 group-hover:text-nu-200 transition">
                                <?= $gal['title'] ?></h4>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="py-10 text-center text-gray-400 text-sm">Belum ada galeri dokumentasi.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>