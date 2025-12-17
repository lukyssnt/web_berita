<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Add Event
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date = $_POST['event_date'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $user_id = $_SESSION['user_id'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Format foto tidak didukung! Browser tidak bisa menampilkan foto format HEIC (iPhone).\\n\\nSilakan convert dulu ke JPG/PNG lalu upload ulang.'); window.location='events.php';</script>";
            exit;
        }

        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . '_event_' . preg_replace('/[^A-Za-z0-9.-]/', '', $filename); // Sanitize filename
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
            $image = 'uploads/' . $file_name;
        }
    }

    $query = "INSERT INTO events (user_id, title, slug, description, event_date, location, image) 
              VALUES ($user_id, '$title', '$slug', '$description', '$event_date', '$location', '$image')";
    mysqli_query($conn, $query);
    header("Location: events.php");
    exit;
}

// Delete Event
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM events WHERE id = $id");
    header("Location: events.php");
    exit;
}

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Agenda Kegiatan</h1>
        <p class="text-gray-400 text-sm mt-1">Kelola jadwal dan dokumentasi kegiatan.</p>
    </div>
    <button onclick="document.getElementById('formCard').classList.toggle('hidden')"
        class="bg-nu-600 hover:bg-nu-800 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-green-900/20 transition-all flex items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah Kegiatan
    </button>
</div>

<!-- Form Card -->
<div id="formCard" class="hidden mb-8 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
    <h3 class="font-bold text-lg mb-6">Input Kegiatan Baru</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kegiatan</label>
                <input type="text" name="title"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                    required placeholder="Contoh: Makesta Raya...">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Lokasi</label>
                <input type="text" name="location"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                    required placeholder="Gedung MWCNU...">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Pelaksanaan</label>
                <input type="date" name="event_date"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                    required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Poster</label>
                <input type="file" name="image"
                    class="w-full px-4 py-2 rounded-xl bg-gray-50 border border-dashed border-gray-300 text-sm"
                    required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 focus:ring-0 transition-all text-sm"
                    required></textarea>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="submit"
                class="bg-gray-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-black transition">Simpan
                Jadwal</button>
        </div>
    </form>
</div>

<!-- List Layout -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while ($row = mysqli_fetch_assoc($events)): ?>
        <div
            class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-lg transition-all group">
            <div class="relative h-48 bg-gray-200">
                <?php if ($row['image']): ?>
                    <img src="../<?= $row['image'] ?>" class="w-full h-full object-cover">
                <?php endif; ?>
                <div
                    class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-xs font-bold shadow-sm">
                    <?= date('d M Y', strtotime($row['event_date'])) ?>
                </div>
            </div>
            <div class="p-6">
                <h4 class="font-bold text-lg text-gray-800 mb-2 line-clamp-1"><?= $row['title'] ?></h4>
                <div class="flex items-center text-xs text-gray-500 mb-4">
                    <i class="bi bi-geo-alt mr-1"></i> <?= $row['location'] ?>
                </div>
                <p class="text-sm text-gray-400 line-clamp-2 mb-6"><?= $row['description'] ?></p>

                <div class="flex items-center justify-between border-t border-gray-50 pt-4">
                    <span class="text-xs text-gray-400">Diposting admin</span>
                    <a href="events.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus kegiatan ini?')"
                        class="text-red-500 hover:text-red-700 text-sm font-medium">Hapus</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php require_once 'template_footer.php'; ?>