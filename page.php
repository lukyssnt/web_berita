<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_GET['slug'])) {
    header("Location: index.php");
    exit;
}

$slug = mysqli_real_escape_string($conn, $_GET['slug']);
$query = "SELECT * FROM pages WHERE slug = '$slug'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Halaman tidak ditemukan.";
    exit;
}

$page = mysqli_fetch_assoc($result);

require_once 'includes/header.php';
?>

<div class="bg-gray-50 min-h-screen pb-20 pt-10">
    <div class="container mx-auto px-4 lg:px-12">

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Content -->
            <main class="lg:w-3/4">
                <div class="bg-white rounded-3xl p-8 md:p-12 border border-gray-100 shadow-sm">
                    <h1
                        class="text-3xl md:text-5xl font-serif font-bold text-gray-900 mb-8 border-b border-gray-100 pb-8">
                        <?= $page['title'] ?>
                    </h1>

                    <div class="prose prose-lg prose-green max-w-none text-gray-700 font-light leading-relaxed">
                        <?= $page['content'] ?>
                    </div>
                </div>
            </main>

            <!-- Sidebar -->
            <aside class="lg:w-1/4 space-y-8">
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-24">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Tentang Kami</h3>
                    <ul class="space-y-2">
                        <?php
                        $links = mysqli_query($conn, "SELECT title, slug FROM pages ORDER BY title ASC");
                        while ($link = mysqli_fetch_assoc($links)):
                            ?>
                            <li>
                                <a href="page.php?slug=<?= $link['slug'] ?>"
                                    class="block px-4 py-2 rounded-lg text-sm font-medium hover:bg-nu-50 hover:text-nu-600 transition <?= $slug == $link['slug'] ? 'bg-nu-50 text-nu-600 font-bold' : 'text-gray-500' ?>">
                                    <?= $link['title'] ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </aside>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>