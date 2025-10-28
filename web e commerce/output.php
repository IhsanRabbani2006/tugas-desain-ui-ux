<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
$nama_produk = "Kaos Distro Elevendays";
$harga_produk = "Rp 95.000";
$rating = "★★★★★";
$jumlah_ulasan = "4.8 (124 Ulasan)";
$deskripsi_singkat = "Kaos polos berbahan katun 30s yang lembut dan menyerap keringat. Tersedia dalam berbagai ukuran dan warna. Cocok untuk penggunaan sehari-hari.";
$gambar_url = "https://down-id.img.susercontent.com/file/id-11134207-7r98o-ll1t5oz5j8e867";

// Data ulasan
$ulasan = [
    [
        "nama" => "Budi Santoso",
        "rating" => "★★★★★",
        "komentar" => "Bahan kaosnya sangat adem dan nyaman dipakai. Ukuran pas sesuai deskripsi. Pengiriman cepat. Sangat puas!"
    ],
    [
        "nama" => "Citra Dewi",
        "rating" => "★★★★☆",
        "komentar" => "Kualitasnya bagus, tapi warna yang saya pesan sedikit berbeda dari foto. Overall oke."
    ]
];

// Mulai output HTML menggunakan PHP
echo '<!DOCTYPE html>';
echo '<html lang="id">';
echo '<head>';
echo '    <meta charset="UTF-8">';
echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '    <title>Elevendays - Kaos Unisex</title>'; // Judul halaman
echo '</head>';
echo '<body>';
echo '<div class="container">';
echo '    <div class="product-detail">';
echo '        <div class="product-image">';
echo '            <img src="' . $gambar_url . '" alt="Kaos Polos Premium">'; // Menggunakan variabel gambar
echo '        </div>';
echo '';
echo '        <div class="product-info">';
echo '            <div class="rating">';
echo '                ' . $rating . ' '; // Menggunakan variabel rating
echo '                <span>' . $jumlah_ulasan . '</span>'; // Menggunakan variabel ulasan
echo '            </div>';
echo '';
echo '            <h1>' . $nama_produk . '</h1>'; // Menggunakan variabel nama produk
echo '            <p class="price">' . $harga_produk . '</p>'; // Menggunakan variabel harga
echo '';
echo '            <div class="variant-option">';
echo '                <label for="material-select">Pilih Bahan:</label>';
echo '                <div class="variant-buttons">';
echo '                    <button>Cotton Combed 30s</button>';
echo '                    <button class="selected">Cotton Bamboo</button>';
echo '                    <button>Dry Fit (Sport)</button>';
echo '                </div>';
echo '            </div>';
echo '';
echo '            <p style="margin-top: 20px;">';
echo '                <strong>Deskripsi Singkat:</strong> ' . $deskripsi_singkat; // Menggunakan variabel deskripsi
echo '            </p>';
echo '';
echo '            <div class="actions">';
echo '                <button>Tambah ke Keranjang</button>';
echo '            </div>';
echo '        </div>';
echo '    </div>';
echo '';
echo '    <div class="reviews">';
echo '        <h2>Ulasan Pelanggan (' . count($ulasan) . ')</h2>';
echo '        ';

// Loop untuk menampilkan ulasan
foreach ($ulasan as $review) {
    echo '        <div class="review-item">';
    echo '            <span class="reviewer-name">' . $review["nama"] . '</span>';
    echo '            <div class="review-rating">' . $review["rating"] . '</div>';
    echo '            <p>' . $review["komentar"] . '</p>';
    echo '        </div>';
    echo '';
}

echo '        </div>'; // Penutup div.reviews
echo '</div>'; // Penutup div.container
echo '';
echo '</body>';
echo '</html>';
?>