<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once 'auth_check.php';

// Handle Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Handle Text Inputs
    $text_inputs = ['site_name', 'site_description', 'contact_address', 'contact_phone', 'contact_email', 'social_facebook', 'social_instagram', 'social_youtube', 'social_tiktok'];
    foreach ($text_inputs as $key) {
        if (isset($_POST[$key])) {
            $val = mysqli_real_escape_string($conn, $_POST[$key]);
            mysqli_query($conn, "UPDATE settings SET setting_value = '$val' WHERE setting_key = '$key'");
        }
    }

    // 2. Handle File Uploads
    $file_inputs = ['logo_ipnu', 'logo_ippnu'];
    $upload_dir = '../uploads/';

    foreach ($file_inputs as $key) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] == 0) {
            $tmp_name = $_FILES[$key]['tmp_name'];
            $name = basename($_FILES[$key]['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            // Validasi ektensi
            $allowed = ['png', 'jpg', 'jpeg', 'svg', 'webp'];
            if (in_array($ext, $allowed)) {
                $new_name = $key . '_' . time() . '.' . $ext;
                if (move_uploaded_file($tmp_name, $upload_dir . $new_name)) {
                    // Save path relative to root
                    $db_path = 'uploads/' . $new_name; // Sesuai struktur biasa
                    mysqli_query($conn, "UPDATE settings SET setting_value = '$db_path' WHERE setting_key = '$key'");
                }
            }
        }
    }

    echo "<script>alert('Pengaturan berhasil disimpan!'); window.location='settings.php';</script>";
    exit;
}

require_once 'template_header.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan Situs</h1>
        <p class="text-gray-400 text-sm mt-1">Konfigurasi informasi utama website.</p>
    </div>
    <button form="settingsForm" type="submit"
        class="bg-nu-600 hover:bg-nu-800 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-green-900/20 transition-all flex items-center gap-2">
        <i class="bi bi-save"></i> Simpan Perubahan
    </button>
</div>

<form id="settingsForm" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- Informasi Umum -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
        <h3 class="font-bold text-lg border-b border-gray-100 pb-4 mb-2">Informasi Umum</h3>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Website</label>
            <input type="text" name="site_name" value="<?= get_setting('site_name') ?>"
                class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition font-medium">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Meta SEO)</label>
            <textarea name="site_description" rows="4"
                class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm"><?= get_setting('site_description') ?></textarea>
        </div>
    </div>

    <!-- Identitas Visual (Logo) -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
        <h3 class="font-bold text-lg border-b border-gray-100 pb-4 mb-2">Identitas Visual (Logo)</h3>

        <div class="grid grid-cols-2 gap-6">
            <!-- Logo IPNU -->
            <div class="space-y-3">
                <label class="block text-sm font-bold text-gray-700">Logo IPNU</label>
                <div
                    class="w-full aspect-square rounded-xl bg-gray-100 flex items-center justify-center p-4 border border-dashed border-gray-300 relative overflow-hidden group">
                    <img src="<?= base_url(get_setting('logo_ipnu')) ?>" class="max-w-full max-h-full object-contain">
                    <div
                        class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <i class="bi bi-pencil text-white text-2xl"></i>
                    </div>
                </div>
                <input type="file" name="logo_ipnu"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-nu-50 file:text-nu-700 hover:file:bg-nu-100 cursor-pointer">
            </div>

            <!-- Logo IPPNU -->
            <div class="space-y-3">
                <label class="block text-sm font-bold text-gray-700">Logo IPPNU</label>
                <div
                    class="w-full aspect-square rounded-xl bg-gray-100 flex items-center justify-center p-4 border border-dashed border-gray-300 relative overflow-hidden group">
                    <img src="<?= base_url(get_setting('logo_ippnu')) ?>" class="max-w-full max-h-full object-contain">
                    <div
                        class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <i class="bi bi-pencil text-white text-2xl"></i>
                    </div>
                </div>
                <input type="file" name="logo_ippnu"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-nu-50 file:text-nu-700 hover:file:bg-nu-100 cursor-pointer">
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-2">* Format: PNG, JPG, SVG. Latar belakang transparan lebih baik.</p>
    </div>

    <!-- Kontak -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
        <h3 class="font-bold text-lg border-b border-gray-100 pb-4 mb-2">Kontak Organisasi</h3>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
            <input type="text" name="contact_address" value="<?= get_setting('contact_address') ?>"
                class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Telepon/WA</label>
                <input type="text" name="contact_phone" value="<?= get_setting('contact_phone') ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input type="email" name="contact_email" value="<?= get_setting('contact_email') ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
            </div>
        </div>
    </div>

    <!-- Social Media -->
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
        <h3 class="font-bold text-lg border-b border-gray-100 pb-4 mb-2">Media Sosial</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2"><i
                        class="bi bi-facebook mr-1"></i> Facebook</label>
                <input type="text" name="social_facebook" value="<?= get_setting('social_facebook') ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2"><i
                        class="bi bi-instagram mr-1"></i> Instagram</label>
                <input type="text" name="social_instagram" value="<?= get_setting('social_instagram') ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2"><i
                        class="bi bi-youtube mr-1"></i> YouTube</label>
                <input type="text" name="social_youtube" value="<?= get_setting('social_youtube') ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2"><i
                        class="bi bi-tiktok mr-1"></i> TikTok</label>
                <input type="text" name="social_tiktok" value="<?= get_setting('social_tiktok') ?>"
                    class="w-full px-5 py-3 rounded-xl bg-gray-50 border-transparent focus:bg-white focus:border-nu-600 outline-none transition text-sm">
            </div>
        </div>
    </div>
</form>

<?php require_once 'template_footer.php'; ?>