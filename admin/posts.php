<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Logic Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM posts WHERE id = $id");
    header("Location: posts.php");
    exit;
}

// Logic Search & List
$where = "1=1";
$search_keyword = "";
if (isset($_GET['search'])) {
    $search_keyword = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (posts.title LIKE '%$search_keyword%')";
}

if (isset($_GET['status'])) {
    $status_filter = mysqli_real_escape_string($conn, $_GET['status']);
    $where .= " AND posts.status = '$status_filter'";
}

$query = "SELECT posts.*, categories.name as category_name, users.name as author_name 
          FROM posts 
          JOIN categories ON posts.category_id = categories.id 
          JOIN users ON posts.user_id = users.id 
          WHERE $where
          ORDER BY posts.created_at DESC";
$posts = mysqli_query($conn, $query);

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Berita & Opini</h1>
        <p class="text-gray-400 text-sm mt-1">
            <?php if ($search_keyword): ?>
                Menampilkan hasil pencarian untuk "<strong><?= htmlspecialchars($search_keyword) ?></strong>"
            <?php else: ?>
                Kelola semua artikel yang akan dipublikasikan.
            <?php endif; ?>
        </p>
    </div>
    <div class="flex gap-3">
        <?php if ($search_keyword): ?>
            <a href="posts.php"
                class="bg-gray-100 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-200 transition-all">
                Reset
            </a>
        <?php endif; ?>
        <a href="posts-create.php"
            class="bg-nu-600 hover:bg-nu-800 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-green-900/20 transition-all flex items-center gap-2">
            <i class="bi bi-plus-lg"></i> Tulis Baru
        </a>
    </div>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-400 tracking-wider">
                <th class="p-6 font-semibold">Judul Artikel</th>
                <th class="p-6 font-semibold">Kategori</th>
                <th class="p-6 font-semibold">Penulis</th>
                <th class="p-6 font-semibold">Tanggal</th>
                <th class="p-6 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (mysqli_num_rows($posts) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($posts)): ?>
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="p-6">
                            <div class="font-bold text-gray-800"><?= $row['title'] ?></div>
                            <div class="text-xs text-gray-400 mt-1"><?= $row['views'] ?>x Dilihat</div>
                        </td>
                        <td class="p-6">
                            <span
                                class="px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-nu-600 border border-green-100">
                                <?= $row['category_name'] ?>
                            </span>
                        </td>
                        <td class="p-6">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-gray-200 text-xs flex items-center justify-center font-bold text-gray-500 overflow-hidden">
                                    <?php if (isset($row['author_name'])): ?>
                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['author_name']) ?>&background=random"
                                            class="w-full h-full">
                                    <?php else: ?>
                                        <i class="bi bi-person"></i>
                                    <?php endif; ?>
                                </div>
                                <span class="text-sm font-medium text-gray-600"><?= $row['author_name'] ?? 'Unknown' ?></span>
                            </div>
                        </td>
                        <td class="p-6 text-sm text-gray-500">
                            <?= date('d M Y', strtotime($row['created_at'])) ?>
                        </td>
                        <td class="p-6 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="../detail.php?slug=<?= $row['slug'] ?>" target="_blank"
                                    class="w-8 h-8 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-800 hover:text-white transition"
                                    title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="posts-edit.php?id=<?= $row['id'] ?>"
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition"
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="posts.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus artikel ini?')"
                                    class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="p-10 text-center text-gray-400">
                        <i class="bi bi-inbox text-4xl mb-2 block"></i>
                        Tidak ada data ditemukan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'template_footer.php'; ?>