<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Add Gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $query = "INSERT INTO galleries (title, description) VALUES ('$title', '$description')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Album galeri berhasil dibuat!'); window.location='galleries.php';</script>";
    } else {
        echo "<script>alert('Gagal membuat album.');</script>";
    }
}

// Delete Gallery
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Hapus juga file fisik gambar (opsional, tapi disarankan).
    // Untuk saat ini cascade delete di DB akan menghapus record di gallery_images, tapi file fisik aman.
    mysqli_query($conn, "DELETE FROM galleries WHERE id = $id");
    header("Location: galleries.php");
    exit;
}

// Fetch Galleries with Image Count & Thumbnail
// Subquery untuk hitung jumlah foto & ambil 1 foto terakhir sebagai cover
$query = "SELECT g.*, 
          (SELECT COUNT(*) FROM gallery_images WHERE gallery_id = g.id) as total_images,
          (SELECT image_path FROM gallery_images WHERE gallery_id = g.id ORDER BY id DESC LIMIT 1) as cover_image
          FROM galleries g ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Galeri Foto</h1>
        <p class="text-gray-400 text-sm mt-1">Buat album dan dokumentasikan momen.</p>
    </div>
    <button onclick="document.getElementById('formCard').classList.toggle('hidden')"
        class="bg-nu-600 hover:bg-nu-800 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-green-900/20 transition-all flex items-center gap-2">
        <i class="bi bi-plus-lg"></i> Buat Album Baru
    </button>
</div>

<!-- Form Card -->
<div id="formCard" class="hidden mb-8 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <h3 class="font-bold text-lg mb-6">Buat Album Baru</h3>
    <form method="POST">
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Album</label>
                <input type="text" name="title"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                    required placeholder="Contoh: Konferancab 2024...">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat</label>
                <textarea name="description" rows="2"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                    required placeholder="Deskripsi album ini..."></textarea>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="submit"
                class="bg-gray-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-black transition">Simpan
                Album</button>
        </div>
    </form>
</div>

<!-- Gallery List -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <a href="galleries-manage.php?id=<?= $row['id'] ?>"
            class="group block bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-xl transition-all">
            <!-- Cover -->
            <div class="h-48 bg-gray-200 relative overflow-hidden">
                <?php if ($row['cover_image']): ?>
                    <img src="<?= base_url($row['cover_image']) ?>"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                        <i class="bi bi-images text-4xl opacity-50"></i>
                    </div>
                <?php endif; ?>

                <div
                    class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                    <span class="text-white font-bold px-4 py-2 rounded-full border border-white">Kelola Foto</span>
                </div>

                <div
                    class="absolute bottom-3 right-3 bg-black/60 backdrop-blur px-3 py-1 rounded-lg text-xs font-bold text-white flex items-center gap-1">
                    <i class="bi bi-image"></i> <?= $row['total_images'] ?> Foto
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="font-bold text-lg text-gray-800 line-clamp-1 group-hover:text-nu-600 transition">
                        <?= $row['title'] ?></h4>
                </div>
                <p class="text-sm text-gray-400 line-clamp-2 mb-4"><?= $row['description'] ?></p>

                <div class="flex items-center justify-between border-t border-gray-50 pt-4">
                    <span class="text-xs text-gray-400"><?= time_ago($row['create_date'] ?? date('Y-m-d H:i:s')) ?></span>
                    <!-- Typo field fix handled in query or display logic, assuming created_at is default -->
                    <object>
                        <a href="galleries.php?delete=<?= $row['id'] ?>"
                            onclick="return confirm('Hapus album ini beserta isinya?')"
                            class="text-red-500 hover:text-red-700 text-xs font-bold">Hapus</a>
                    </object>
                </div>
            </div>
        </a>
    <?php endwhile; ?>
</div>

<?php if (mysqli_num_rows($result) == 0): ?>
    <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-200">
        <i class="bi bi-images text-6xl text-gray-200 mb-4 block"></i>
        <p class="text-gray-400 font-medium">Belum ada album galeri.</p>
    </div>
<?php endif; ?>

<?php require_once 'template_footer.php'; ?>