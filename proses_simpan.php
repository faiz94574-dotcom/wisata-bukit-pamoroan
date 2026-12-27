<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $paket = mysqli_real_escape_string($conn, $_POST['paket']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jumlah = intval($_POST['jumlah']);
    $metode = mysqli_real_escape_string($conn, $_POST['metodeKontak']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    // Hitung total harga (sederhana berdasarkan string paket)
    $harga_satuan = 0;
    if (strpos($paket, '275.000') !== false) $harga_satuan = 275000;
    elseif (strpos($paket, '195.000') !== false) $harga_satuan = 195000;
    elseif (strpos($paket, '425.000') !== false) $harga_satuan = 425000;
    elseif (strpos($paket, '145.000') !== false) $harga_satuan = 145000;

    $total_harga = $harga_satuan * $jumlah;
    
    // Generate Kode Booking unik
    $kode_booking = "BP-" . strtoupper(substr(md5(time()), 0, 6));

    $sql = "INSERT INTO pemesanan (kode_booking, nama_lengkap, telepon, paket_wisata, tanggal_kunjungan, jumlah_peserta, metode_kontak, pesan, total_harga, status_pembayaran) 
            VALUES ('$kode_booking', '$nama', '$telepon', '$paket', '$tanggal', '$jumlah', '$metode', '$pesan', '$total_harga', 'Cash')";

    if (mysqli_query($conn, $sql)) {
        header("Location: tiket.php?kode=$kode_booking");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
