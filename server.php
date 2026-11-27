<?php
// Pastikan request yang masuk adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Tangkap data 'nama' dan hapus spasi di awal/akhir
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

    // Validasi: Jika kosong, kirim pesan error
    if (empty($nama)) {
        echo "Input nama tidak boleh kosong!";
    } else {
        // Jika ada isinya, kirim pesan sukses
        echo "Halo, " . htmlspecialchars($nama) . "! Selamat datang di AJAX!";
    }
    
} else {
    // Jika bukan POST, tolak akses
    echo "Akses ditolak.";
}
?>