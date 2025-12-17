<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header("Location: pages.php");
    exit;
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM pages WHERE id = $id";
$page = mysqli_fetch_assoc(mysqli_query($conn, $query));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    // Slug optional update? usually slug fixed to maintain SEO, but let's re-generate only if title changes significantly? Nah, keep slug persistent or manual? for now keep slug persistent unless advanced.
    // Let's just update Title and Content.

    $query = "UPDATE pages SET title = '$title', content = '$content' WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Perubahan disimpan!'); window.location='pages.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan.');</script>";
    }
}

require_once 'template_header.php';
?>

<div class="mb-8">
    <a href="pages.php" class="text-gray-400 hover:text-nu-600 text-sm font-bold mb-4 inline-block"><i
            class="bi bi-arrow-left"></i> Kembali</a>
    <h1 class="text-2xl font-bold text-gray-800">Edit Halaman</h1>
</div>

<form method="POST" class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <div class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Judul Halaman</label>
            <input type="text" name="title" value="<?= $page['title'] ?>"
                class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition font-bold text-lg"
                required>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Slug (URL)</label>
            <input type="text" value="<?= $page['slug'] ?>" disabled
                class="w-full px-5 py-3 rounded-xl bg-gray-100 text-gray-500 border-transparent font-mono text-sm cursor-not-allowed">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Konten</label>
            <textarea name="content" rows="15"
                class="editor-content w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                required><?= $page['content'] ?></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-nu-600 hover:bg-nu-800 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-green-900/20">Simpan
                Perubahan</button>
        </div>
    </div>
</form>

<?php require_once 'template_footer.php'; ?>