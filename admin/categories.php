<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Handle Add
if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    mysqli_query($conn, "INSERT INTO categories (name, slug) VALUES ('$name', '$slug')");
    echo "<script>alert('Kategori berhasil ditambahkan!'); window.location='categories.php';</script>";
}

// Handle Update
if (isset($_POST['update_category'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    mysqli_query($conn, "UPDATE categories SET name = '$name', slug = '$slug' WHERE id = $id");
    echo "<script>alert('Kategori berhasil diperbarui!'); window.location='categories.php';</script>";
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Check usage first logic can be added later
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    header("Location: categories.php");
    exit;
}

// Fetch Categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Kategori Berita</h1>
        <p class="text-gray-400 text-sm mt-1">Kelola kategori untuk mengelompokkan artikel.</p>
    </div>

    <!-- Button Trigger Modal (Simple toggle logic via JS/Alpine or just direct form) -->
    <!-- For simplicity, I'll put the Add Form in a card on the side or top. Let's do Side by Side. -->
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Form Add/Edit -->
    <div>
        <?php
        $edit_mode = false;
        if (isset($_GET['edit'])) {
            $edit_id = (int) $_GET['edit'];
            $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM categories WHERE id = $edit_id"));
            if ($edit_data)
                $edit_mode = true;
        }
        ?>
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm sticky top-6">
            <h3 class="font-bold text-lg mb-4 text-gray-800"><?= $edit_mode ? 'Edit Kategori' : 'Tambah Kategori' ?>
            </h3>
            <form method="POST">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label>
                    <input type="text" name="name" value="<?= $edit_mode ? $edit_data['name'] : '' ?>"
                        class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                        placeholder="Contoh: Opini, Berita..." required>
                </div>

                <div class="flex gap-2">
                    <?php if ($edit_mode): ?>
                        <a href="categories.php"
                            class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-bold hover:bg-gray-200 transition text-center">Batal</a>
                        <button type="submit" name="update_category"
                            class="flex-1 bg-nu-600 text-white py-3 rounded-xl font-bold hover:bg-nu-800 transition shadow-lg shadow-green-900/20">Update</button>
                    <?php else: ?>
                        <button type="submit" name="add_category"
                            class="w-full bg-nu-600 text-white py-3 rounded-xl font-bold hover:bg-nu-800 transition shadow-lg shadow-green-900/20">Tambah
                            Baru</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- List Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-400 tracking-wider">
                        <th class="p-5 font-semibold">Nama</th>
                        <th class="p-5 font-semibold">Slug</th>
                        <th class="p-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-5 font-bold text-gray-800"><?= $row['name'] ?></td>
                            <td class="p-5 text-gray-500 text-sm"><?= $row['slug'] ?></td>
                            <td class="p-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="categories.php?edit=<?= $row['id'] ?>"
                                        class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition"><i
                                            class="bi bi-pencil"></i></a>
                                    <a href="categories.php?delete=<?= $row['id'] ?>"
                                        onclick="return confirm('Hapus kategori ini?')"
                                        class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition"><i
                                            class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once 'template_footer.php'; ?>