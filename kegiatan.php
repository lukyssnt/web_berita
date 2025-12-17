<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$query = "SELECT * FROM events ORDER BY event_date DESC";
$result = mysqli_query($conn, $query);
?>

<div class="bg-white py-12">
    <div class="container mx-auto px-4 lg:px-12">

        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="max-w-2xl">
                <h1 class="text-4xl font-serif font-bold text-gray-900 mb-4">Agenda Kegiatan</h1>
                <p class="text-gray-500">Jadwal kegiatan PC IPNU IPPNU Boyolali. Jangan lewatkan momen penting
                    organisasi.</p>
            </div>
            <!-- Filter Logic (Dummy UI for now) -->
            <div class="flex bg-gray-100 p-1 rounded-xl">
                <button
                    class="px-4 py-2 bg-white rounded-lg shadow-sm text-sm font-bold text-gray-900">Mendatang</button>
                <button class="px-4 py-2 text-sm font-bold text-gray-500 hover:text-gray-900">Selesai</button>
            </div>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while ($row = mysqli_fetch_assoc($result)):
                    $date = strtotime($row['event_date']);
                    $day = date('d', $date);
                    $month = date('M', $date);
                    $is_past = $date < time();
                    ?>
                    <!-- Event Card -->
                    <div
                        class="group relative bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full <?= $is_past ? 'opacity-75 grayscale hover:grayscale-0' : '' ?>">

                        <!-- Image Area -->
                        <div class="h-64 bg-gray-200 relative overflow-hidden cursor-pointer"
                            onclick="window.location='detail-kegiatan.php?id=<?= $row['id'] ?>'">
                            <?php if ($row['image']): ?>
                                <img src="<?= $row['image'] ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-nu-50 text-nu-200"><i
                                        class="bi bi-calendar-event text-5xl"></i></div>
                            <?php endif; ?>

                            <!-- Date Badge -->
                            <div class="absolute top-4 left-4 bg-white rounded-xl shadow-lg p-3 text-center min-w-[70px]">
                                <span class="block text-2xl font-bold text-gray-900 leading-none"><?= $day ?></span>
                                <span class="block text-xs font-bold text-red-500 uppercase"><?= $month ?></span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8 flex flex-col flex-1">
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 font-serif group-hover:text-nu-600 transition">
                                    <?= $row['title'] ?>
                                </h3>
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <i class="bi bi-geo-alt-fill text-nu-600"></i> <?= $row['location'] ?>
                                </div>
                            </div>
                            <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-1">
                                <?= $row['description'] ?>
                            </p>


                            <a href="detail-kegiatan.php?id=<?= $row['id'] ?>"
                                class="w-full block text-center py-3 rounded-xl border-2 border-nu-100 text-nu-700 font-bold hover:bg-nu-600 hover:text-white hover:border-nu-600 transition">
                                Lihat Informasi
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20">
                <p class="text-gray-400">Belum ada kegiatan terjadwal.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>