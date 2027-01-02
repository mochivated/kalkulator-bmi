<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

$nama = $_POST["nama"] ?? "";
$berat = $_POST["berat"] ?? "";
$tinggi = $_POST["tinggi"] ?? "";

if (!is_string($nama) || !is_string($berat) || !is_string($tinggi)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$nama = trim($nama);
$berat = trim($berat);
$tinggi = trim($tinggi);

$errors = [];
if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}
if (!is_numeric($berat) || $berat < 20 || $berat > 300) {
    $errors[] = "Berat badan harus berupa angka 20 sampai 300 kg.";
}
if (!is_numeric($tinggi) || $tinggi < 100 || $tinggi > 250) {
    $errors[] = "Tinggi badan harus berupa angka 100 sampai 250 cm.";
}

if ($errors) {
    http_response_code(422);
} else {
    $tinggiMeter = $tinggi / 100;

    // Dibulatkan sebelum dicek supaya angka yang tampil selalu cocok dengan kategorinya.
    $bmi = round($berat / ($tinggiMeter * $tinggiMeter), 1);

    if ($bmi < 18.5) {
        $kategori = "Kurus";
        $saran = "Tambah porsi makan bergizi secara bertahap. Kalau berat badan turun tanpa sebab yang jelas, periksa ke dokter.";
    } elseif ($bmi < 25) {
        $kategori = "Normal";
        $saran = "Pertahankan pola makanmu dan tetap rutin bergerak.";
    } elseif ($bmi < 30) {
        $kategori = "Berat badan berlebih";
        $saran = "Kurangi minuman manis dan gorengan, lalu tambah waktu bergerak setiap hari.";
    } else {
        $kategori = "Obesitas";
        $saran = "Konsultasikan dengan dokter atau puskesmas sebelum memulai program diet.";
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Kalkulator BMI</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <a class="judul-situs" href="index.php">Kalkulator BMI</a>
        <nav>
            <a href="index.php#kategori">Kategori</a>
            <a href="index.php#tips">Tips sehat</a>
        </nav>
    </header>

    <main>
        <section class="hasil">
            <?php if ($errors): ?>
                <h1>Periksa kembali isian</h1>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <h1>Hasil BMI <?= htmlspecialchars($nama, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></h1>
                <p class="angka angka-besar"><?= number_format($bmi, 1, ",", ".") ?></p>
                <p>Kategori: <strong><?= $kategori ?></strong></p>

                <label for="skala">Posisi BMI pada skala 15 sampai 40</label>
                <meter id="skala" min="15" max="40" low="18.5" high="24.9" optimum="22" value="<?= $bmi ?>"></meter>

                <h2>Saran</h2>
                <p><?= $saran ?></p>
                <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
            <?php endif; ?>
            <a href="index.php">Kembali ke form</a>
        </section>
    </main>

    <footer>
        <p>Daiva Fauzani Aqil Susilo, A12.2025.07429</p>
    </footer>
</body>

</html>
