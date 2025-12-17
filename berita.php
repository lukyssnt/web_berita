<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Logic Pencarian
$where_clause = "status = 'published'";
if (isset($_GET['q'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['q']);
    $where_clause .= " AND (title LIKE '%$keyword%' OR content LIKE '%$keyword%')";
    $search_title = 'Hasil pencarian: "' . htmlspecialchars($_GET['q']) . '"';
} else {
    $search_title = 'Berita & Opini Terkini';
}

$query = "SELECT posts.*, categories.name as category_name, users.name as author_name 
          FROM posts 
          JOIN categories ON posts.category_id = categories.id 
          JOIN users ON posts.user_id = users.id 
          WHERE $where_clause
          ORDER BY posts.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4 lg:px-12">

        <div class="text-center max-w-2xl mx-auto mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4"><?= $search_title ?></h1>
            <p class="text-gray-500">Ikuti perkembangan terbaru kegiatan dan pemikiran pelajar NU Boyolali.</p>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <!-- News Card -->
                    <article
                        class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 group flex flex-col h-full">
                        <div class="relative h-56 overflow-hidden">
                            <?php if ($row['image']): ?>
                                <img src="<?= $row['image'] ?>" alt="<?= $row['title'] ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full bg-nu-50 flex items-center justify-center text-nu-200"><i
                                        class="bi bi-image text-5xl"></i></div>
                            <?php endif; ?>
                            <div
                                class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-nu-700 shadow-sm uppercase tracking-wider">
                                <?= $row['category_name'] ?>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center text-xs text-gray-400 mb-3 gap-3">
                                <span class="flex items-center gap-1"><i class="bi bi-calendar"></i>
                                    <?= date('d M Y', strtotime($row['created_at'])) ?></span>
                                <span class="flex items-center gap-1"><i class="bi bi-person"></i>
                                    <?= $row['author_name'] ?></span>
                            </div>
                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 font-serif leading-snug group-hover:text-nu-600 transition-colors">
                                <a href="detail.php?slug=<?= $row['slug'] ?>">
                                    <?= $row['title'] ?>
                                </a>
                            </h3>
                            <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-1">
                                <?= potong_teks(strip_tags($row['content']), 120) ?>...
                            </p>
                            <a href="detail.php?slug=<?= $row['slug'] ?>"
                                class="inline-flex items-center text-sm font-bold text-nu-600 hover:text-nu-800 transition pt-4 border-t border-gray-50 group-hover:border-gray-100 mt-auto">
                                Baca Selengkapnya <i
                                    class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                <i class="bi bi-search text-6xl text-gray-200 mb-4 block"></i>
                <h3 class="text-xl font-bold text-gray-400">Belum ada berita ditemukan.</h3>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>