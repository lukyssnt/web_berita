<?php
// Base URL configuration - Sesuaikan dengan folder project Anda
define('BASE_URL', 'http://localhost/PC%20IPNU%20IPPNU/');

// Fungsi base_url robust
function base_url($path = '')
{
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return $path;
    }
    return BASE_URL . $path;
}

// Fungsi redirect
function redirect($path)
{
    header("Location: " . base_url($path));
    exit;
}

// Fungsi untuk format tanggal Indonesia
function tanggal_indo($tanggal)
{
    $bulan = array(
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
}

// Fungsi untuk memotong teks (Excerpt)
function potong_teks($text, $limit = 100)
{
    $text = strip_tags($text);
    if (strlen($text) > $limit) {
        $text = substr($text, 0, $limit);
        $text = substr($text, 0, strrpos($text, ' '));
        $text .= '...';
    }
    return $text;
}

// Fungsi escape string (keamanan dasar)
function e($string)
{
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

// Fungsi Time Ago
function time_ago($timestamp)
{
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes = round($seconds / 60);           // value 60 is seconds
    $hours = round($seconds / 3600);         // value 3600 is 60 minutes * 60 sec
    $days = round($seconds / 86400);        // value 86400 is 24 hours * 60 minutes * 60 sec
    $weeks = round($seconds / 604800);       // value 604800 is 7 days * 24 hours * 60 minutes * 60 sec
    $months = round($seconds / 2629440);      // value 2629440 is ((365+365+365+365+366)/5/12) days * 24 hours * 60 minutes * 60 sec
    $years = round($seconds / 31553280);     // value 31553280 is (365+365+365+365+366)/5 days * 24 hours * 60 minutes * 60 sec

    if ($seconds <= 60) {
        return "Baru saja";
    } else if ($minutes <= 60) {
        if ($minutes == 1) {
            return "1 menit lalu";
        } else {
            return "$minutes menit lalu";
        }
    } else if ($hours <= 24) {
        if ($hours == 1) {
            return "1 jam lalu";
        } else {
            return "$hours jam lalu";
        }
    } else if ($days <= 7) {
        if ($days == 1) {
            return "Kemarin";
        } else {
            return "$days hari lalu";
        }
    } else if ($weeks <= 4.3) {
        if ($weeks == 1) {
            return "1 minggu lalu";
        } else {
            return "$weeks minggu lalu";
        }
    } else if ($months <= 12) {
        if ($months == 1) {
            return "1 bulan lalu";
        } else {
            return "$months bulan lalu";
        }
    } else {
        if ($years == 1) {
            return "1 tahun lalu";
        } else {
            return "$years tahun lalu";
        }
    }
}

// Fungsi Ambil Setting
function get_setting($key)
{
    global $conn;
    static $settings_cache = [];

    if (isset($settings_cache[$key])) {
        return $settings_cache[$key];
    }

    $query = "SELECT setting_value FROM settings WHERE setting_key = '$key'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $val = mysqli_fetch_assoc($result)['setting_value'];
        $settings_cache[$key] = $val;
        return $val;
    }

    return ''; // Return empty string if key not found
}
?>