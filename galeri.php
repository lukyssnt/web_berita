<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Pagination simple (optional, but good practice)
$query = "SELECT g.*, 
          (SELECT COUNT(*) FROM gallery_images WHERE gallery_id = g.id) as total_images,
          (SELECT image_path FROM gallery_images WHERE gallery_id = g.id ORDER BY id DESC LIMIT 1) as cover_image
          FROM galleries g ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="bg-white py-12">
    <div class="container mx-auto px-4 lg:px-12">

        <div class="text-center max-w-2xl mx-auto mb-16">
            <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Galeri Dokumentasi</h1>
            <p class="text-gray-500">Kumpulan momen kegiatan dan dokumentasi PC IPNU IPPNU Boyolali.</p>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <a href="detail-galeri.php?id=<?= $row['id'] ?>" class="group block">
                        <div
                            class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                            <!-- Cover -->
                            <div class="aspect-[4/3] bg-gray-200 relative overflow-hidden">
                                <?php if ($row['cover_image']): ?>
                                    <img src="<?= base_url($row['cover_image']) ?>"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-300">
                                        <i class="bi bi-images text-5xl"></i>
                                    </div>
                                <?php endif; ?>

                                <div
                                    class="absolute bottom-4 right-4 bg-black/60 backdrop-blur text-white px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                                    <i class="bi bi-camera"></i> <?= $row['total_images'] ?>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="font-bold text-xl text-gray-900 mb-2 group-hover:text-nu-600 transition">
                                    <?= $row['title'] ?></h3>
                                <p class="text-gray-500 text-sm line-clamp-2"><?= $row['description'] ?></p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-gray-50 rounded-3xl">
                <i class="bi bi-images text-6xl text-gray-300 mb-4 block"></i>
                <p class="text-gray-500">Belum ada album galeri yang dibuat.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>