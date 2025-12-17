<footer class="bg-gray-900 text-white pt-16 pb-8 border-t border-gray-800 mt-auto">
    <div class="container mx-auto px-4 lg:px-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">

            <!-- Brand -->
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="<?= base_url(get_setting('logo_ipnu')) ?>" alt="Logo"
                        class="w-10 h-10 brightness-0 invert">
                    <div>
                        <h5 class="font-serif font-bold text-lg leading-none"><?= get_setting('site_name') ?></h5>
                        <span class="text-xs text-gray-500 tracking-widest uppercase">Boyolali</span>
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    <?= get_setting('site_description') ?>
                </p>
                <div class="flex gap-4">
                    <a href="<?= get_setting('social_facebook') ?>"
                        class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-nu-600 transition"><i
                            class="bi bi-facebook text-sm"></i></a>
                    <a href="<?= get_setting('social_instagram') ?>"
                        class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-nu-600 transition"><i
                            class="bi bi-instagram text-sm"></i></a>
                    <a href="<?= get_setting('social_youtube') ?>"
                        class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-nu-600 transition"><i
                            class="bi bi-youtube text-sm"></i></a>
                    <a href="<?= get_setting('social_tiktok') ?>"
                        class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-nu-600 transition"><i
                            class="bi bi-tiktok text-sm"></i></a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h6 class="font-bold text-white mb-6 uppercase tracking-wider text-xs">Jelajahi</h6>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="index.php" class="hover:text-nu-400 transition">Beranda</a></li>
                    <li><a href="berita.php" class="hover:text-nu-400 transition">Berita & Opini</a></li>
                    <li><a href="kegiatan.php" class="hover:text-nu-400 transition">Agenda</a></li>
                    <li><a href="#" class="hover:text-nu-400 transition">Kontak</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div>
                <h6 class="font-bold text-white mb-6 uppercase tracking-wider text-xs">Profil & Info</h6>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="page.php?slug=struktur-organisasi" class="hover:text-nu-400 transition">Struktur
                            Organisasi</a></li>
                    <li><a href="page.php?slug=sejarah" class="hover:text-nu-400 transition">Sejarah</a></li>
                    <li><a href="page.php?slug=visi-misi" class="hover:text-nu-400 transition">Visi & Misi</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h6 class="font-bold text-white mb-6 uppercase tracking-wider text-xs">Hubungi Kami</h6>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li class="flex items-start gap-3">
                        <i class="bi bi-geo-alt mt-1 text-nu-500"></i>
                        <span><?= get_setting('contact_address') ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bi bi-telephone text-nu-500"></i>
                        <span><?= get_setting('contact_phone') ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bi bi-envelope text-nu-500"></i>
                        <span><?= get_setting('contact_email') ?></span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-gray-500 text-center md:text-left">&copy; <?= date('Y') ?> PC IPNU IPPNU Boyolali.
                Developed with <span class="text-red-500">♥</span> by Kader NU.</p>
            <div class="flex gap-6 text-xs text-gray-600">

            </div>
        </div>
    </div>
</footer>
</body>

</html>