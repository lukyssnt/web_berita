<?php
require_once '../includes/db.php';
require_once 'auth_check.php';

// DATA
$posts_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts");
$posts_count = mysqli_fetch_assoc($posts_res)['total'];

$events_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM events");
$events_count = mysqli_fetch_assoc($events_res)['total'];

$msg_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM quotes");
$quotes_count = mysqli_fetch_assoc($msg_res)['total'];

$pend_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts WHERE status = 'pending'");
$pending_count = mysqli_fetch_assoc($pend_res)['total'];

// Data Contributors for Team Widget
$users_res = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 3");

require_once 'template_header.php';
?>

<!-- HEADER DASHBOARD CONTENT -->
<div class="flex justify-between items-end mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-1">Dashboard</h1>
        <p class="text-gray-400 text-sm font-medium">Plan, prioritize, and accomplish your tasks with ease.</p>
    </div>
    <div class="flex gap-4">
        <a href="posts-create.php"
            class="bg-nu-800 text-white px-6 py-3 rounded-full font-medium text-sm hover:bg-nu-900 transition shadow-lg shadow-green-900/20 flex items-center gap-2">
            <i class="bi bi-plus-lg"></i> Add Berita
        </a>
    </div>
</div>

<!-- ROW 1: STATS CARDS -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- CARD 1: DARK GREEN (Total Projects) -->
    <a href="posts.php"
        class="bg-nu-800 rounded-[32px] p-6 text-white relative overflow-hidden flex flex-col justify-between h-48 group transition hover:scale-[1.02]">
        <div class="absolute -right-4 top-0 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
        <div class="flex justify-between items-start">
            <span class="text-sm text-green-100 font-medium">Total Berita</span>
            <div
                class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm transform group-hover:rotate-45 transition-transform">
                <i class="bi bi-arrow-up-right"></i>
            </div>
        </div>
        <div>
            <h2 class="text-5xl font-bold mb-2"><?= $posts_count ?></h2>
            <div
                class="inline-flex items-center gap-1 bg-white/10 px-2 py-1 rounded text-[10px] font-bold text-green-200">
                <i class="bi bi-graph-up-arrow"></i> Active Content
            </div>
        </div>
    </a>

    <!-- CARD 2: WHITE -->
    <!-- CARD 2: GREEN (Kegiatan Selesai) -->
    <a href="events.php"
        class="bg-nu-800 rounded-[32px] p-6 text-white relative overflow-hidden flex flex-col justify-between h-48 group transition hover:scale-[1.02]">
        <div class="absolute -right-4 top-0 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
        <div class="flex justify-between items-start z-10">
            <span class="text-sm text-green-100 font-medium">Kegiatan Selesai</span>
            <div
                class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm transform group-hover:rotate-45 transition-transform">
                <i class="bi bi-arrow-up-right"></i>
            </div>
        </div>
        <div class="z-10">
            <h2 class="text-5xl font-bold mb-2"><?= $events_count ?></h2>
            <div
                class="inline-flex items-center gap-1 bg-white/10 px-2 py-1 rounded text-[10px] font-bold text-green-200">
                <i class="bi bi-check-circle"></i> Completed events
            </div>
        </div>
    </a>

    <!-- CARD 3: GREEN (Opini Masuk) -->
    <a href="quotes.php"
        class="bg-nu-800 rounded-[32px] p-6 text-white relative overflow-hidden flex flex-col justify-between h-48 group transition hover:scale-[1.02]">
        <div class="absolute -right-4 top-0 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
        <div class="flex justify-between items-start z-10">
            <span class="text-sm text-green-100 font-medium">Opini Masuk</span>
            <div
                class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm transform group-hover:rotate-45 transition-transform">
                <i class="bi bi-arrow-up-right"></i>
            </div>
        </div>
        <div class="z-10">
            <h2 class="text-5xl font-bold mb-2"><?= $quotes_count ?></h2>
            <div
                class="inline-flex items-center gap-1 bg-white/10 px-2 py-1 rounded text-[10px] font-bold text-green-200">
                <i class="bi bi-clock"></i> Waiting review
            </div>
        </div>
    </a>

    <!-- CARD 4: GREEN (Pending Review) -->
    <div
        class="bg-nu-800 rounded-[32px] p-6 text-white relative overflow-hidden flex flex-col justify-between h-48 group transition hover:scale-[1.02]">
        <div class="absolute -right-4 top-0 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
        <div class="flex justify-between items-start z-10">
            <span class="text-sm text-green-100 font-medium">Pending Review</span>
            <div
                class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm transform group-hover:rotate-45 transition-transform">
                <i class="bi bi-arrow-up-right"></i>
            </div>
        </div>
        <div class="z-10">
            <h2 class="text-5xl font-bold mb-2"><?= $pending_count ?></h2>
            <div
                class="inline-flex items-center gap-1 bg-white/10 px-2 py-1 rounded text-[10px] font-bold <?= $pending_count > 0 ? 'text-yellow-200' : 'text-green-200' ?>">
                <?php if($pending_count > 0): ?>
                    <i class="bi bi-exclamation-circle"></i> Need Action
                <?php else: ?>
                    <i class="bi bi-slash-circle"></i> All Cleared
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ROW 2 -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Analytics -->
    <div class="lg:col-span-2 bg-white rounded-[32px] p-8 shadow-sm">
        <div class="flex justify-between items-center mb-8">
            <h3 class="font-bold text-lg text-gray-900">Statistik Pengunjung</h3>
            <div class="flex gap-2 text-xs font-bold text-gray-400">
                <span class="bg-black text-white px-2 py-1 rounded cursor-pointer">Weekly</span>
                <span class="px-2 py-1 cursor-pointer hover:bg-gray-100 rounded">Monthly</span>
            </div>
        </div>
        <div class="flex items-end justify-between h-40 px-4 gap-4">
            <?php
            $heights = [40, 60, 35, 80, 55, 45, 30];
            $days = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
            $active_day = 3;
            foreach ($heights as $i => $h):
                $isActive = ($i == $active_day);
                $color = $isActive ? 'bg-nu-800 shadow-lg shadow-green-900/30' : 'bg-gray-100 pattern-diagonal-lines';
                ?>
                <div class="flex flex-col items-center flex-1 group">
                    <?php if ($isActive): ?><span
                            class="mb-2 text-xs font-bold bg-gray-900 text-white px-2 py-0.5 rounded opacity-0 group-hover:opacity-100 transition">74%</span><?php endif; ?>
                    <div class="w-full rounded-t-2xl <?= $color ?> transition-all duration-500 hover:bg-nu-600 relative overflow-hidden"
                        style="height: <?= $h ?>%;"></div>
                    <span class="mt-3 text-xs font-bold text-gray-400"><?= $days[$i] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Team -->
    <div class="bg-white rounded-[32px] p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-gray-900">Kontributor</h3>
            <a href="users.php"
                class="border border-gray-200 rounded-full px-3 py-1 text-[10px] font-bold hover:bg-gray-50 flex items-center gap-1">
                <i class="bi bi-people"></i> Manage Team
            </a>
        </div>
        <div class="space-y-4">
            <?php while ($user = mysqli_fetch_assoc($users_res)): ?>
                <div class="flex items-center gap-3">
                    <?php
                    $u_img_dashboard = $user['image'] ? base_url($user['image']) : "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=random";
                    ?>
                    <img src="<?= $u_img_dashboard ?>" class="w-10 h-10 rounded-full object-cover">
                    <div class="flex-1">
                        <h5 class="text-sm font-bold text-gray-900"><?= $user['name'] ?></h5>
                        <p class="text-[10px] text-gray-400"><?= $user['role'] ?></p>
                    </div>
                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-1 rounded font-bold">Active</span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php require_once 'template_footer.php'; ?>