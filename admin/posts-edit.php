<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header("Location: posts.php");
    exit;
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM posts WHERE id = $id";
$post = mysqli_fetch_assoc(mysqli_query($conn, $query));

if (!$post) {
    header("Location: posts.php");
    exit;
}

// Ambil Kategori
$cat_query = mysqli_query($conn, "SELECT * FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = (int) $_POST['category_id'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $status = $_POST['status'];

    // Slug (optional update, usually kept static for SEO, but let's allow update here)
    // $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    // Handle Image Update
    $image_query = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $file_name = time() . '_' . $_FILES['image']['name'];
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
            $new_image = 'uploads/' . $file_name;
            $image_query = ", image = '$new_image'";
            // Hapus gambar lama jika ada? (Optional cleanup)
        }
    }

    $update = "UPDATE posts SET 
               title = '$title', 
               category_id = $category_id, 
               content = '$content', 
               status = '$status',
               updated_at = NOW()
               $image_query
               WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Berita berhasil diperbarui!'); window.location='posts.php';</script>";
    } else {
        echo "<script>alert('Gagal update berita.');</script>";
    }
}

require_once 'template_header.php';
?>

<div class="mb-8">
    <a href="posts.php" class="text-gray-400 hover:text-nu-600 text-sm font-bold mb-4 inline-block"><i
            class="bi bi-arrow-left"></i> Kembali</a>
    <h1 class="text-2xl font-bold text-gray-800">Edit Berita</h1>
</div>

<form method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left: Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Judul Artikel</label>
                <input type="text" name="title" value="<?= $post['title'] ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition font-bold text-lg"
                    required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Konten Berita</label>
                <!-- Tambahkan class editor-content untuk CKEditor -->
                <textarea name="content"
                    class="editor-content w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                    rows="15"><?= $post['content'] ?></textarea>
            </div>
        </div>

        <!-- Right: Sidebar Settings -->
        <div class="space-y-6">
            <!-- Status -->
            <div class="bg-gray-50 p-6 rounded-2xl">
                <label class="block text-sm font-bold text-gray-700 mb-2">Status Publikasi</label>

                <?php if (($_SESSION['user_role'] ?? 'penulis') === 'penulis'): ?>
                    <div
                        class="bg-yellow-50 text-yellow-700 px-4 py-3 rounded-xl text-sm font-medium border border-yellow-100 flex items-center gap-2 mb-2">
                        <i class="bi bi-info-circle"></i>
                        <span>Status: <?= ucfirst($post['status']) ?></span>
                    </div>
                    <p class="text-xs text-gray-400">Anda tidak dapat mengubah status publikasi secara langsung.</p>
                    <!-- Keep current status or force pending on edit? Let's keep current status for simplicity or force pending if logic requires re-review. For now keep current. -->
                    <input type="hidden" name="status" value="<?= $post['status'] ?>">
                <?php else: ?>
                    <select name="status"
                        class="w-full px-4 py-2 rounded-xl border-gray-200 outline-none focus:border-nu-600 cursor-pointer">
                        <option value="published" <?= $post['status'] == 'published' ? 'selected' : '' ?>>Published (Tayang)
                        </option>
                        <option value="draft" <?= $post['status'] == 'draft' ? 'selected' : '' ?>>Draft (Simpan)</option>
                        <option value="pending" <?= $post['status'] == 'pending' ? 'selected' : '' ?>>Pending Review</option>
                    </select>
                <?php endif; ?>
            </div>

            <!-- Kategori -->
            <div class="bg-gray-50 p-6 rounded-2xl">
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                <select name="category_id"
                    class="w-full px-4 py-2 rounded-xl border-gray-200 outline-none focus:border-nu-600">
                    <?php while ($cat = mysqli_fetch_assoc($cat_query)): ?>
                        <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= $cat['name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Gambar Utama -->
            <div class="bg-gray-50 p-6 rounded-2xl">
                <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Utama</label>
                <?php if ($post['image']): ?>
                    <img src="<?= base_url($post['image']) ?>" class="w-full rounded-lg mb-4 h-32 object-cover">
                <?php endif; ?>
                <input type="file" name="image"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-white file:text-nu-700 hover:file:bg-nu-50 cursor-pointer">
                <p class="text-xs text-gray-400 mt-2">Biarkan kosong jika tidak ingin mengganti gambar.</p>
            </div>

            <button type="submit"
                class="w-full bg-nu-600 hover:bg-nu-800 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-green-900/20">
                Simpan Perubahan
            </button>
        </div>

    </div>
</form>

<?php require_once 'template_footer.php'; ?>