<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Hanya admin yang boleh akses page ini (Role check simple)
if ($_SESSION['user_role'] !== 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='index.php';</script>";
    exit;
}

// Add User
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah dipakai!";
    } else {
        $query = "INSERT INTO users (name, username, password, role) VALUES ('$name', '$username', '$password', '$role')";
        mysqli_query($conn, $query);
        header("Location: users.php");
        exit;
    }
}

// Delete User
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Cegah hapus diri sendiri
    if ($id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    }
    header("Location: users.php");
    exit;
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Tim</h1>
        <p class="text-gray-400 text-sm mt-1">Kelola akun administrator dan penulis.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Form Tambah -->
    <div>
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm sticky top-6">
            <h3 class="font-bold text-lg mb-6">Tambah Anggota</h3>
            <?php if (isset($error)): ?>
                <div class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm mb-4"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="name"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 transition text-sm"
                        required>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Username</label>
                    <input type="text" name="username"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 transition text-sm"
                        required>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 transition text-sm"
                        required>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Role</label>
                    <select name="role"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 transition text-sm">
                        <option value="penulis">Penulis</option>
                        <option value="editor">Editor</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit"
                    class="w-full bg-nu-600 text-white py-3 rounded-xl font-bold hover:bg-nu-800 transition">Simpan
                    Akun</button>
            </form>
        </div>
    </div>

    <!-- List User -->
    <div class="lg:col-span-2">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php while ($user = mysqli_fetch_assoc($users)): ?>
                <div
                    class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full border-2 border-gray-100 p-0.5">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=random"
                                class="rounded-full">
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-800"><?= $user['name'] ?></h5>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-400">@<?= $user['username'] ?></span>
                                <span
                                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 uppercase text-gray-500"><?= $user['role'] ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <a href="users.php?delete=<?= $user['id'] ?>" onclick="return confirm('Hapus user ini?')"
                            class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center opacity-0 group-hover:opacity-100 transition hover:bg-red-500 hover:text-white">
                            <i class="bi bi-trash"></i>
                        </a>
                    <?php else: ?>
                        <span class="text-xs text-green-500 font-bold bg-green-50 px-2 py-1 rounded">You</span>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</div>

<?php require_once 'template_footer.php'; ?>