<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Handle Update Profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Update Basic Info & Avatar
    if (isset($_POST['update_profile'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $username = mysqli_real_escape_string($conn, $_POST['username']);

        // Cek username unique jika berubah
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' AND id != $user_id");
        if (mysqli_num_rows($check) > 0) {
            $error_msg = "Username sudah digunakan!";
        } else {
            $image_query = "";
            // Handle Image Upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                if (in_array($ext, $allowed)) {
                    $target_dir = "../uploads/users/";
                    if (!file_exists($target_dir)) {
                        mkdir($target_dir, 0777, true);
                    }
                    $file_name = time() . '_user_' . $user_id . '.' . $ext;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
                        $new_image = 'uploads/users/' . $file_name;
                        $image_query = ", image = '$new_image'";

                        // Update session pic
                        // (Requires re-login or manual fetch on header, generally fine if we fetch from DB in header)
                    }
                } else {
                    $error_msg = "Format foto tidak didukung. Gunakan JPG/PNG.";
                }
            }

            if (!$error_msg) {
                $query = "UPDATE users SET name = '$name', username = '$username' $image_query WHERE id = $user_id";
                if (mysqli_query($conn, $query)) {
                    $_SESSION['user_name'] = $name; // Update session name
                    $success_msg = "Profil berhasil diperbarui!";
                } else {
                    $error_msg = "Gagal menyimpan perubahan.";
                }
            }
        }
    }

    // 2. Change Password
    if (isset($_POST['change_password'])) {
        $old_pass = $_POST['old_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        $get_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id"));

        if (password_verify($old_pass, $get_user['password'])) {
            if ($new_pass === $confirm_pass) {
                if (strlen($new_pass) >= 6) {
                    $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                    mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE id = $user_id");
                    $success_msg = "Password berhasil diubah!";
                } else {
                    $error_msg = "Password minimal 6 karakter.";
                }
            } else {
                $error_msg = "Konfirmasi password tidak cocok.";
            }
        } else {
            $error_msg = "Password lama salah.";
        }
    }
}

// Fetch Current Data
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));

require_once 'template_header.php';
?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Pengaturan Profil</h1>
    <p class="text-gray-400 text-sm mt-1">Kelola informasi akun Anda di sini.</p>
</div>

<?php if ($success_msg): ?>
    <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
        <i class="bi bi-check-circle-fill text-xl"></i>
        <?= $success_msg ?>
    </div>
<?php endif; ?>

<?php if ($error_msg): ?>
    <div class="bg-red-100 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
        <i class="bi bi-exclamation-triangle-fill text-xl"></i>
        <?= $error_msg ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Profile Info -->
    <div class="lg:col-span-2">
        <form method="POST" enctype="multipart/form-data"
            class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
            <h3 class="font-bold text-gray-800 text-lg mb-6 border-b pb-4">Identitas Diri</h3>

            <div class="flex flex-col md:flex-row gap-8 items-start mb-6">
                <!-- Avatar Preview -->
                <div class="flex-shrink-0 relative group">
                    <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-gray-100 shadow-sm">
                        <?php if ($user['image']): ?>
                            <img src="<?= base_url($user['image']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=random"
                                class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex-1 w-full space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto Profil</label>
                        <input type="file" name="image"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-nu-50 file:text-nu-700 hover:file:bg-nu-100 cursor-pointer border border-gray-200 rounded-xl">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Max: 2MB.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= $user['name'] ?>"
                            class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition font-bold text-gray-800"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Username (Login)</label>
                        <input type="text" name="username" value="<?= $user['username'] ?>"
                            class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                            required>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-50">
                <button type="submit" name="update_profile"
                    class="bg-nu-600 hover:bg-nu-800 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-green-900/20">Simpan
                    Profil</button>
            </div>
        </form>
    </div>

    <!-- Password -->
    <div>
        <form method="POST" class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm sticky top-6">
            <h3 class="font-bold text-gray-800 text-lg mb-6 border-b pb-4">Ganti Password</h3>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password Lama</label>
                    <input type="password" name="old_password"
                        class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                    <input type="password" name="new_password"
                        class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="confirm_password"
                        class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition"
                        required>
                </div>
            </div>

            <button type="submit" name="change_password"
                class="w-full bg-gray-800 hover:bg-black text-white px-8 py-3 rounded-xl font-bold transition">Update
                Password</button>
        </form>
    </div>

</div>

<?php require_once 'template_footer.php'; ?>