<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Ambil ID
if (!isset($_GET['id'])) {
    header("Location: kegiatan.php");
    exit;
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM events WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Kegiatan tidak ditemukan.";
    exit;
}

$event = mysqli_fetch_assoc($result);

// Format Tanggal
$date = strtotime($event['event_date']);
$day = date('d', $date);
$month = date('F Y', $date);
$dayName = date('l', $date);

require_once 'includes/header.php';
?>

<div class="container mx-auto px-4 lg:px-12 py-12">
    <!-- Breadcrumb -->
    <div class="flex items-center text-sm text-gray-400 mb-8 gap-2">
        <a href="index.php" class="hover:text-nu-600">Beranda</a>
        <i class="bi bi-chevron-right text-xs"></i>
        <a href="kegiatan.php" class="hover:text-nu-600">Agenda Kegiatan</a>
        <i class="bi bi-chevron-right text-xs"></i>
        <span class="text-nu-600 font-bold truncate max-w-[200px]"><?= $event['title'] ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

        <!-- MAIN CONTENT (Left) -->
        <main class="lg:col-span-8">
            <h1 class="text-3xl md:text-5xl font-serif font-bold text-gray-900 leading-tight mb-8">
                <?= $event['title'] ?>
            </h1>

            <!-- Poster Image -->
            <div class="rounded-2xl overflow-hidden shadow-lg mb-10 bg-gray-100">
                <?php if ($event['image']): ?>
                    <img src="<?= str_replace(' ', '%20', base_url($event['image'])) ?>"
                        class="w-full h-full object-contain max-h-[600px] mx-auto" alt="<?= $event['title'] ?>">
                <?php else: ?>
                    <div class="h-64 flex items-center justify-center text-gray-400">
                        <i class="bi bi-image text-6xl"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="prose prose-lg prose-green max-w-none text-gray-700 font-light leading-relaxed">
                <h3 class="font-bold text-gray-900">Deskripsi Kegiatan</h3>
                <?= nl2br($event['description']) ?>
            </div>

            <!-- Share -->
            <div class="mt-12 pt-8 border-t border-gray-100">
                <h4 class="font-bold text-gray-900 mb-4">Bagikan Informasi Ini:</h4>
                <div class="flex gap-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(base_url("detail-kegiatan.php?id=$id")) ?>"
                        target="_blank"
                        class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:-translate-y-1 transition"><i
                            class="bi bi-facebook"></i></a>
                    <a href="whatsapp://send?text=<?= urlencode($event['title'] . ' ' . base_url("detail-kegiatan.php?id=$id")) ?>"
                        class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:-translate-y-1 transition"><i
                            class="bi bi-whatsapp"></i></a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-gray-600 text-white flex items-center justify-center hover:-translate-y-1 transition"
                        onclick="navigator.clipboard.writeText(window.location.href); alert('Link disalin!')"><i
                            class="bi bi-link-45deg"></i></a>
                </div>
            </div>
        </main>

        <!-- SIDEBAR INFO (Right) -->
        <aside class="lg:col-span-4 space-y-8">
            <!-- Info Box -->
            <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100 sticky top-24">
                <h3 class="font-bold text-xl font-serif mb-6 pb-4 border-b border-gray-100">Detail Pelaksanaan</h3>

                <div class="space-y-6">
                    <div class="flex gap-4 items-start">
                        <div
                            class="w-10 h-10 rounded-full bg-nu-50 text-nu-600 flex items-center justify-center shrink-0">
                            <i class="bi bi-calendar-event text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal</p>
                            <p class="font-bold text-gray-900"><?= $dayName ?>, <?= $day ?> <?= $month ?></p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="w-10 h-10 rounded-full bg-nu-50 text-nu-600 flex items-center justify-center shrink-0">
                            <i class="bi bi-clock text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Waktu</p>
                            <p class="font-bold text-gray-900">08:00 WIB - Selesai</p>
                            <p class="text-xs text-gray-400 mt-1">(Waktu menyesuaikan)</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="w-10 h-10 rounded-full bg-nu-50 text-nu-600 flex items-center justify-center shrink-0">
                            <i class="bi bi-geo-alt text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Lokasi</p>
                            <p class="font-bold text-gray-900"><?= $event['location'] ?></p>
                            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($event['location']) ?>"
                                target="_blank" class="text-xs text-nu-600 font-bold hover:underline mt-1 block">Lihat
                                di Peta</a>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <a href="kegiatan.php"
                        class="block w-full py-3 bg-gray-100 rounded-xl text-center font-bold text-gray-600 hover:bg-gray-200 transition">Kembali
                        ke Agenda</a>
                </div>
            </div>
        </aside>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>