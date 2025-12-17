<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Ambil Slug
if (!isset($_GET['slug'])) {
    header("Location: index.php");
    exit;
}

$slug = mysqli_real_escape_string($conn, $_GET['slug']);
$query = "SELECT posts.*, categories.name as category_name, users.name as author_name 
          FROM posts 
          JOIN categories ON posts.category_id = categories.id 
          JOIN users ON posts.user_id = users.id 
          WHERE posts.slug = '$slug' AND posts.status = 'published'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Berita tidak ditemukan."; // Bisa diganti 404 page cantik
    exit;
}

$post = mysqli_fetch_assoc($result);

// Update Views
mysqli_query($conn, "UPDATE posts SET views = views + 1 WHERE id = " . $post['id']);

// News Lain (Sidebar)
$sidebar_news = mysqli_query($conn, "SELECT title, slug, image, created_at FROM posts WHERE id != " . $post['id'] . " ORDER BY created_at DESC LIMIT 4");

require_once 'includes/header.php';
?>

<div class="container mx-auto px-4 lg:px-12 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

        <!-- MAIN CONTENT -->
        <main class="lg:col-span-8">
            <!-- Breadcrumb -->
            <div class="flex items-center text-sm text-gray-400 mb-6 gap-2">
                <a href="index.php" class="hover:text-nu-600">Beranda</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <a href="berita.php" class="hover:text-nu-600">Berita</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-nu-600 font-bold truncate max-w-[200px]"><?= $post['category_name'] ?></span>
            </div>

            <!-- Title & Meta -->
            <h1 class="text-3xl md:text-5xl font-serif font-bold text-gray-900 leading-tight mb-6">
                <?= $post['title'] ?>
            </h1>

            <div class="flex items-center gap-6 text-sm text-gray-500 mb-8 border-b border-gray-100 pb-8">
                <div class="flex items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($post['author_name']) ?>&background=random"
                        class="w-8 h-8 rounded-full">
                    <span class="font-bold text-gray-700"><?= $post['author_name'] ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="bi bi-calendar3"></i>
                    <?= tanggal_indo($post['created_at']) ?>
                </div>
                <div class="flex items-center gap-2">
                    <i class="bi bi-eye"></i>
                    <?= $post['views'] ?>x
                </div>
            </div>

            <!-- Featured Image -->
            <?php if ($post['image']): ?>
                <div class="rounded-2xl overflow-hidden shadow-lg mb-10">
                    <img src="<?= $post['image'] ?>" class="w-full h-auto object-cover max-h-[500px]"
                        alt="<?= $post['title'] ?>">
                </div>
            <?php endif; ?>

            <!-- Content Body -->
            <article class="prose prose-lg prose-green max-w-none text-gray-700 font-light leading-relaxed">
                <?= nl2br($post['content']) ?>
                <!-- Note: nl2br is basic, if HTML stored use html_entity_decode wrapper -->
            </article>

            <!-- Share Tags -->
            <div class="mt-12 pt-8 border-t border-gray-100">
                <h4 class="font-bold text-gray-900 mb-4">Bagikan Artikel:</h4>
                <div class="flex gap-3">
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:-translate-y-1 transition"><i
                            class="bi bi-facebook"></i></a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:-translate-y-1 transition"><i
                            class="bi bi-whatsapp"></i></a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-sky-400 text-white flex items-center justify-center hover:-translate-y-1 transition"><i
                            class="bi bi-twitter"></i></a>
                </div>
            </div>
        </main>

        <!-- SIDEBAR -->
        <aside class="lg:col-span-4 space-y-8">
            <!-- Search Widget -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-lg mb-4 font-serif">Cari Berita</h3>
                <form action="berita.php" method="GET" class="relative">
                    <input type="text" name="q"
                        class="w-full pl-4 pr-10 py-3 bg-gray-50 rounded-xl text-sm focus:ring-1 focus:ring-nu-600 outline-none transition"
                        placeholder="Kata kunci...">
                    <button type="submit"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-nu-600">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <!-- Recent Posts -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-lg font-serif">Terbaru</h3>
                </div>
                <div class="space-y-6">
                    <?php while ($side_news = mysqli_fetch_assoc($sidebar_news)): ?>
                        <a href="detail.php?slug=<?= $side_news['slug'] ?>" class="flex gap-4 group">
                            <div class="w-20 h-20 rounded-xl bg-gray-200 overflow-hidden shrink-0">
                                <?php if ($side_news['image']): ?>
                                    <img src="<?= $side_news['image'] ?>"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4
                                    class="font-bold text-gray-900 text-sm leading-snug mb-2 group-hover:text-nu-600 transition">
                                    <?= $side_news['title'] ?></h4>
                                <span class="text-xs text-gray-400"><?= tanggal_indo($side_news['created_at']) ?></span>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </aside>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>