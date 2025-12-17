<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Create Quote
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    mysqli_query($conn, "INSERT INTO quotes (content, author) VALUES ('$content', '$author')");
    header("Location: quotes.php");
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM quotes WHERE id = $id");
    header("Location: quotes.php");
    exit;
}

$quotes = mysqli_query($conn, "SELECT * FROM quotes ORDER BY id DESC");

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Quotes & Kata Mutiara</h1>
        <p class="text-gray-400 text-sm mt-1">Kelola konten penyemangat yang muncul di halaman depan.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-12 gap-8">

    <!-- Form Section -->
    <div class="md:col-span-4">
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm sticky top-6">
            <h3 class="font-bold text-lg mb-4">Tambah Baru</h3>
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Isi Quote</label>
                    <textarea name="content" rows="4"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                        required placeholder="Tulis kata mutiara..."></textarea>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Tokoh / Sumber</label>
                    <input type="text" name="author"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                        required placeholder="Nama Tokoh...">
                </div>
                <button type="submit"
                    class="w-full bg-nu-600 text-white px-4 py-3 rounded-xl font-bold hover:bg-nu-800 transition shadow-lg shadow-green-900/10">Simpan
                    Quote</button>
            </form>
        </div>
    </div>

    <!-- List Section -->
    <div class="md:col-span-8 space-y-4">
        <?php while ($row = mysqli_fetch_assoc($quotes)): ?>
            <div
                class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all flex justify-between items-center group">
                <div class="max-w-lg">
                    <h4 class="text-lg font-serif italic text-gray-700 mb-2">"<?= $row['content'] ?>"</h4>
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-1 bg-nu-600 rounded-full"></span>
                        <span class="text-sm font-bold text-gray-500 uppercase tracking-wider"><?= $row['author'] ?></span>
                    </div>
                </div>
                <a href="quotes.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus?')"
                    class="w-10 h-10 rounded-full bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition opacity-0 group-hover:opacity-100">
                    <i class="bi bi-trash"></i>
                </a>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<?php require_once 'template_footer.php'; ?>