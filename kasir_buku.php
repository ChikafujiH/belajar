<?php
$nama_pelanggan = readline("Masukkan Nama Pelanggan: ");
$judul_buku = readline("Masukkan Judul Buku: ");
$jumlah_buku = (int) readline("Masukkan Jumlah Buku: ");
$harga_satuan = (int) readline("Masukkan Harga Satuan Buku (Rp): ");
$is_member_input = readline("Apakah Member? (ya/tidak): ");
$is_member = strtolower($is_member_input) === "ya" ? true : false;


function hitung_total($jumlah, $harga) {
    return $jumlah * $harga;
}


function hitung_diskon($total, $member) {
    if ($member) {
        return $total * 0.1; 
    } else {
        return 0;
    }
}

function cetak_struk($nama, $judul, $jumlah, $harga, $total, $diskon, $bayar, $member) {
    echo "\n========================================\n";
    echo "       Struk Pembelian - Cahaya Ilmu    \n";
    echo "========================================\n";
    echo "Nama Pelanggan : $nama\n";
    echo "Judul Buku     : $judul\n";
    echo "Jumlah Buku    : $jumlah\n";
    echo "Harga Satuan   : Rp " . number_format($harga, 0, ',', '.') . "\n";
    echo "----------------------------------------\n";
    echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "\n";
    echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "\n";
    echo "----------------------------------------\n";
    echo "Total Bayar    : Rp " . number_format($bayar, 0, ',', '.') . "\n";
    echo "Status Member  : " . ($member ? "Ya" : "Tidak") . "\n";
    echo "========================================\n";
    echo " Terima kasih sudah berbelanja di Cahaya Ilmu\n";
    echo "========================================\n";
}

$total_harga_awal = hitung_total($jumlah_buku, $harga_satuan);
$diskon = hitung_diskon($total_harga_awal, $is_member);
$total_bayar = $total_harga_awal - $diskon;

cetak_struk($nama_pelanggan, $judul_buku, $jumlah_buku, $harga_satuan, $total_harga_awal, $diskon, $total_bayar, $is_member);
?>
