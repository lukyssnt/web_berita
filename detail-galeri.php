<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: galeri.php");
    exit;
}

$id = (int) $_GET['id'];
$album_query = mysqli_query($conn, "SELECT * FROM galleries WHERE id = $id");

if (mysqli_num_rows($album_query) == 0) {
    echo "Album tidak ditemukan.";
    exit;
}

$album = mysqli_fetch_assoc($album_query);
$photos = mysqli_query($conn, "SELECT * FROM gallery_images WHERE gallery_id = $id ORDER BY id DESC");

require_once 'includes/header.php';
?>

<div class="bg-gray-50 min-h-screen pb-20">
    <!-- Header Album -->
    <div class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-4 lg:px-12 py-12">
            <div class="flex items-center text-sm text-gray-400 mb-6 gap-2">
                <a href="index.php" class="hover:text-nu-600">Beranda</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <a href="galeri.php" class="hover:text-nu-600">Galeri</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-nu-600 font-bold">Detail Album</span>
            </div>

            <h1 class="text-3xl md:text-5xl font-serif font-bold text-gray-900 mb-4"><?= $album['title'] ?></h1>
            <p class="text-gray-500 text-lg max-w-3xl"><?= $album['description'] ?></p>
        </div>
    </div>

    <!-- Photo Grid -->
    <div class="container mx-auto px-4 lg:px-12 py-12">
        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            <?php while ($img = mysqli_fetch_assoc($photos)): ?>
                <div class="break-inside-avoid rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 cursor-zoom-in group relative"
                    onclick="openLightbox('<?= base_url($img['image_path']) ?>')">
                    <img src="<?= base_url($img['image_path']) ?>"
                        class="w-full h-auto transform group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition duration-300"></div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if (mysqli_num_rows($photos) == 0): ?>
            <div class="text-center py-20">
                <p class="text-gray-400">Belum ada foto di album ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Simple Lightbox Modal -->
<div id="lightbox"
    class="fixed inset-0 z-[100] bg-black/95 hidden flex items-center justify-center p-4 backdrop-blur-sm transition-opacity duration-300"
    onclick="closeLightbox()">
    <button class="absolute top-6 right-6 text-white text-4xl hover:text-gray-300 transition"><i
            class="bi bi-x"></i></button>
    <img id="lightbox-img" src=""
        class="max-w-full max-h-[90vh] rounded shadow-2xl transform scale-95 transition-transform duration-300">
</div>

<script>
    function openLightbox(src) {
        const lightbox = document.getElementById('lightbox');
        const img = document.getElementById('lightbox-img');

        img.src = src;
        lightbox.classList.remove('hidden');
        // Small delay for animation
        setTimeout(() => {
            img.classList.remove('scale-95');
            img.classList.add('scale-100');
        }, 10);
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        const img = document.getElementById('lightbox-img');

        img.classList.remove('scale-100');
        img.classList.add('scale-95');

        setTimeout(() => {
            lightbox.classList.add('hidden');
            img.src = '';
        }, 200);
    }
</script>

<?php require_once 'includes/footer.php'; ?>