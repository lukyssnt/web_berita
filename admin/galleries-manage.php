<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

if (!isset($_GET['id'])) {
    header("Location: galleries.php");
    exit;
}

$gallery_id = (int) $_GET['id'];
$gallery_query = mysqli_query($conn, "SELECT * FROM galleries WHERE id = $gallery_id");
if (mysqli_num_rows($gallery_query) == 0) {
    header("Location: galleries.php");
    exit;
}
$gallery = mysqli_fetch_assoc($gallery_query);

// Handle Upload Foto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['images'])) {
    $target_dir = "../uploads/gallery/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $count = count($_FILES['images']['name']);
    $success = 0;

    for ($i = 0; $i < $count; $i++) {
        if ($_FILES['images']['error'][$i] == 0) {
            $filename = $_FILES['images']['name'][$i];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($ext, $allowed)) {
                $new_name = time() . '_' . $i . '_' . preg_replace('/[^A-Za-z0-9.-]/', '', $filename);
                if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $target_dir . $new_name)) {
                    $db_path = 'uploads/gallery/' . $new_name;
                    $insert = "INSERT INTO gallery_images (gallery_id, image_path) VALUES ($gallery_id, '$db_path')";
                    mysqli_query($conn, $insert);
                    $success++;
                }
            }
        }
    }

    echo "<script>alert('Berhasil mengupload $success foto.'); window.location='galleries-manage.php?id=$gallery_id';</script>";
}

// Handle Delete Foto
if (isset($_GET['delete_image'])) {
    $img_id = (int) $_GET['delete_image'];
    $get_img = mysqli_query($conn, "SELECT image_path FROM gallery_images WHERE id = $img_id AND gallery_id = $gallery_id");
    if ($row = mysqli_fetch_assoc($get_img)) {
        // Hapus file fisik (optional, need full path)
        // unlink('../' . $row['image_path']); 
        mysqli_query($conn, "DELETE FROM gallery_images WHERE id = $img_id");
    }
    header("Location: galleries-manage.php?id=$gallery_id");
    exit;
}

$images = mysqli_query($conn, "SELECT * FROM gallery_images WHERE gallery_id = $gallery_id ORDER BY id DESC");

require_once 'template_header.php';
?>

<div class="mb-8">
    <a href="galleries.php" class="text-gray-400 hover:text-nu-600 text-sm font-bold mb-4 inline-block"><i
            class="bi bi-arrow-left"></i> Kembali ke Album</a>
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-bold text-gray-800"><?= $gallery['title'] ?></h1>
            <p class="text-gray-400 text-sm mt-1"><?= $gallery['description'] ?></p>
        </div>
        <div class="text-right">
            <span class="bg-nu-50 text-nu-700 px-3 py-1 rounded-lg text-xs font-bold"><?= mysqli_num_rows($images) ?>
                Foto</span>
        </div>
    </div>
</div>

<!-- Upload Box -->
<div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm mb-8">
    <h3 class="font-bold text-gray-800 mb-4">Tambahkan Foto</h3>
    <form method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-4 items-center">
        <div class="flex-1 w-full">
            <input type="file" name="images[]" multiple required
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-nu-50 file:text-nu-700 hover:file:bg-nu-100 cursor-pointer border border-dashed border-gray-300 rounded-xl p-2 bg-gray-50">
            <p class="text-xs text-gray-400 mt-2 ml-1">Bisa pilih banyak foto sekaligus. (JPG, PNG, WEBP)</p>
        </div>
        <button type="submit"
            class="bg-gray-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-black transition w-full md:w-auto shadow-lg">
            <i class="bi bi-cloud-upload mr-2"></i> Upload
        </button>
    </form>
</div>

<!-- Images Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
    <?php while ($img = mysqli_fetch_assoc($images)): ?>
        <div class="group relative aspect-square bg-gray-100 rounded-2xl overflow-hidden border border-gray-200">
            <img src="<?= base_url($img['image_path']) ?>" class="w-full h-full object-cover">

            <div
                class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                <a href="<?= base_url($img['image_path']) ?>" target="_blank"
                    class="w-8 h-8 rounded-full bg-white/20 text-white backdrop-blur flex items-center justify-center hover:bg-white hover:text-black transition"><i
                        class="bi bi-eye"></i></a>
                <a href="galleries-manage.php?id=<?= $gallery_id ?>&delete_image=<?= $img['id'] ?>"
                    onclick="return confirm('Hapus foto ini?')"
                    class="w-8 h-8 rounded-full bg-red-500/80 text-white backdrop-blur flex items-center justify-center hover:bg-red-600 transition"><i
                        class="bi bi-trash"></i></a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php if (mysqli_num_rows($images) == 0): ?>
    <div class="text-center py-12">
        <p class="text-gray-400">Belum ada foto di album ini.</p>
    </div>
<?php endif; ?>

<?php require_once 'template_footer.php'; ?>