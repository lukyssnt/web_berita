<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Delete Page
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Prevent deleting core pages optionally, but for now let's allow it
    mysqli_query($conn, "DELETE FROM pages WHERE id = $id");
    header("Location: pages.php");
    exit;
}

$query = "SELECT * FROM pages ORDER BY title ASC";
$result = mysqli_query($conn, $query);

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Kelola Halaman & Profil</h1>
        <p class="text-gray-400 text-sm mt-1">Struktur organisasi, sejarah, visi misi, dll.</p>
    </div>
    <a href="pages-create.php"
        class="bg-nu-600 hover:bg-nu-800 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-green-900/20 transition-all flex items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah Halaman
    </a>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500">
                    <th class="p-6 font-bold">Judul Halaman</th>
                    <th class="p-6 font-bold">Slug (URL)</th>
                    <th class="p-6 font-bold">Terakhir Update</th>
                    <th class="p-6 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-6 font-bold text-gray-800"><?= $row['title'] ?></td>
                    <td class="p-6">
                        <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-lg text-xs font-mono"><?= $row['slug'] ?></span>
                    </td>
                    <td class="p-6 text-sm text-gray-500"><?= $row['updated_at'] ?></td>
                    <td class="p-6">
                        <div class="flex items-center justify-center gap-2">
                            <a href="../page.php?slug=<?= $row['slug'] ?>" target="_blank" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-200 transition" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="pages-edit.php?id=<?= $row['id'] ?>" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="pages.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus halaman ini?')" class="w-8 h-8 rounded-full bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="4" class="p-8 text-center text-gray-400">Belum ada halaman.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'template_footer.php'; ?>
