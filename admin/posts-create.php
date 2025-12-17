<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

$categories = mysqli_query($conn, "SELECT * FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = (int) $_POST['category_id'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $_SESSION['user_id'];

    if (empty(trim($_POST['content']))) {
        $error = "Konten berita tidak boleh kosong!";
    }

    // Slug & Image Upload Logic (Same as before)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    if (!isset($error)) {
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_name = time() . '_' . $_FILES['image']['name'];
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
                $image = 'uploads/' . $file_name;
            }
        }

        // Role Based Status
        $status = $_POST['status']; // Handled in form (hidden for writer, select for admin)

        $query = "INSERT INTO posts (user_id, category_id, title, slug, content, image, status) 
                  VALUES ($user_id, $category_id, '$title', '$slug', '$content', '$image', '$status')";

        if (mysqli_query($conn, $query)) {
            header("Location: posts.php");
            exit;
        } else {
            $error = "Err: " . mysqli_error($conn);
        }
    }
}

require_once 'template_header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="posts.php"
            class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-nu-600 hover:border-nu-600 transition">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tulis Berita Baru</h1>
            <p class="text-gray-400 text-sm mt-1">Buat artikel menarik untuk pembaca.</p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-8 flex items-center gap-3">
            <i class="bi bi-exclamation-triangle-fill text-xl"></i>
            <div>
                <p class="font-bold">Gagal Menerbitkan!</p>
                <p class="text-sm"><?= $error ?></p>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left: Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Artikel</label>
                        <input type="text" name="title"
                            class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all font-medium text-lg placeholder-gray-400"
                            placeholder="Contoh: Pelantikan Raya IPNU..." required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Konten Berita</label>
                        <textarea name="content" rows="15"
                            class="editor-content w-full px-5 py-4 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-gray-700 leading-relaxed"
                            placeholder="Tulis beritamu di sini..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Settings -->
            <div class="space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm sticky top-6">
                    <h3 class="font-bold text-lg mb-6 text-gray-800">Pengaturan Publikasi</h3>

                    <div class="mb-6">
                        <label
                            class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kategori</label>
                        <select name="category_id"
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all cursor-pointer"
                            required>
                            <option value="">Pilih Kategori</option>
                            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status
                            Publikasi</label>

                        <?php if (($_SESSION['user_role'] ?? 'penulis') === 'penulis'): ?>
                            <div
                                class="bg-yellow-50 text-yellow-700 px-4 py-3 rounded-xl text-sm font-medium border border-yellow-100 flex items-center gap-2">
                                <i class="bi bi-hourglass-split"></i>
                                <span>Menunggu Review Admin</span>
                            </div>
                            <input type="hidden" name="status" value="pending">
                        <?php else: ?>
                            <select name="status"
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all cursor-pointer">
                                <option value="published">Langsung Terbit (Published)</option>
                                <option value="draft">Simpan Draft</option>
                                <option value="pending">Pending Review</option>
                            </select>
                        <?php endif; ?>
                    </div>

                    <div class="mb-8">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Gambar
                            Utama</label>
                        <div
                            class="relative w-full h-48 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 hover:bg-gray-100 hover:border-nu-400 transition cursor-pointer group">
                            <i class="bi bi-cloud-upload text-3xl mb-2 group-hover:scale-110 transition-transform"></i>
                            <span class="text-xs font-medium">Klik untuk upload</span>
                            <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer"
                                accept="image/*">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-nu-600 text-white py-4 rounded-xl font-bold hover:bg-nu-800 transition shadow-lg shadow-green-900/20 flex items-center justify-center gap-2">
                        <?php if (($_SESSION['user_role'] ?? 'penulis') === 'penulis'): ?>
                            <i class="bi bi-send"></i> Kirim untuk Review
                        <?php else: ?>
                            <i class="bi bi-upload"></i> Terbitkan Sekarang
                        <?php endif; ?>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<?php require_once 'template_footer.php'; ?>