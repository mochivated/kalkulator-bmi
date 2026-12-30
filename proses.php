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
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Kalkulator BMI</title>
</head>

<body>
    <header>
        <a href="index.php">Kalkulator BMI</a>
    </header>

    <main>
        <section>
            <?php if ($errors): ?>
                <h1>Periksa kembali isian</h1>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <h1>Data diterima</h1>
                <p>Nama: <?= htmlspecialchars($nama, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                <p>Berat: <?= htmlspecialchars($berat, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?> kg</p>
                <p>Tinggi: <?= htmlspecialchars($tinggi, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?> cm</p>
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
