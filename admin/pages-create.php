<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    // Cek slug unik
    $check = mysqli_query($conn, "SELECT id FROM pages WHERE slug = '$slug'");
    if (mysqli_num_rows($check) > 0) {
        $slug .= '-' . time();
    }

    $query = "INSERT INTO pages (title, slug, content) VALUES ('$title', '$slug', '$content')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Halaman berhasil dibuat!'); window.location='pages.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan.');</script>";
    }
}

require_once 'template_header.php';
?>

<div class="mb-8">
    <a href="pages.php" class="text-gray-400 hover:text-nu-600 text-sm font-bold mb-4 inline-block"><i
            class="bi bi-arrow-left"></i> Kembali</a>
    <h1 class="text-2xl font-bold text-gray-800">Buat Halaman Baru</h1>
</div>

<form method="POST" class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Judul Halaman</label>
            <input type="text" name="title"
                class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition font-bold text-lg"
                placeholder="Judul Halaman..." required>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Konten</label>
            <textarea name="content" rows="15"
                class="editor-content w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                required placeholder="Tulis isi halaman di sini... (Support HTML basic)"></textarea>
            <p class="text-xs text-gray-400 mt-2">Tips: Gunakan tag HTML seperti &lt;p&gt;, &lt;b&gt;, &lt;ul&gt; jika
                ingin format lebih rapi.</p>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-nu-600 hover:bg-nu-800 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-green-900/20">Publikasikan</button>
        </div>
    </div>
</form>

<?php require_once 'template_footer.php'; ?>