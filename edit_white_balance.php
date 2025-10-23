<?php
// pastikan GD Library aktif di php.ini
// upload file ke folder yang sama dengan script ini
// lalu buka di browser: http://localhost/edit.php?file=fotomu.jpg

if (!isset($_GET['file'])) {
    die("Tambahkan ?file=namafile.jpg di URL");
}

$file = $_GET['file'];
if (!file_exists($file)) {
    die("File tidak ditemukan");
}

// buka gambar
$image = imagecreatefromjpeg($file);
if (!$image) {
    die("Gagal membuka gambar");
}

// ambil ukuran gambar
$width = imagesx($image);
$height = imagesy($image);

// bikin salinan baru
$output = imagecreatetruecolor($width, $height);

// salin dulu
imagecopy($output, $image, 0, 0, 0, 0, $width, $height);

// apply filter: brighten + kurangi kuning (buat kulit putih natural)
imagefilter($output, IMG_FILTER_BRIGHTNESS, 10);   // tambah kecerahan
imagefilter($output, IMG_FILTER_CONTRAST, -5);     // naikin kontras dikit
imagefilter($output, IMG_FILTER_COLORIZE, -10, -10, 0); // tone putih agak dingin

// simpan hasil
$outputFile = 'hasil_putih_' . basename($file);
imagejpeg($output, $outputFile, 95);

imagedestroy($image);
imagedestroy($output);

echo "✅ Selesai! Gambar disimpan sebagai: <a href='$outputFile'>$outputFile</a>";
?>