<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator BMI dan Tips Hidup Sehat</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <a class="judul-situs" href="index.php">Kalkulator BMI</a>
        <nav>
            <a href="#kategori">Kategori</a>
            <a href="#tips">Tips sehat</a>
        </nav>
    </header>

    <main>
        <section class="dua-kolom">
            <div>
                <h1>Berat badanmu sudah ideal?</h1>
                <p>BMI (Body Mass Index) membandingkan berat badan dengan tinggi badan.</p>
                <p><strong>BMI = berat (kg) / tinggi (m)²</strong></p>
                <p>Isi tiga kolom di form. Data hanya dihitung, tidak disimpan.</p>
            </div>

            <form action="proses.php" method="post">
                <label for="nama">Nama</label>
                <input id="nama" name="nama" type="text" required maxlength="80">

                <label for="berat">Berat badan (kg)</label>
                <input id="berat" name="berat" type="number" required min="20" max="300" step="0.1">

                <label for="tinggi">Tinggi badan (cm)</label>
                <input id="tinggi" name="tinggi" type="number" required min="100" max="250" step="0.1">

                <button type="submit">Hitung BMI</button>
            </form>
        </section>

        <section id="kategori">
            <h2>Kategori BMI</h2>
            <p>Berlaku untuk usia 20 tahun ke atas. BMI adalah pemeriksaan awal, bukan diagnosis dokter.</p>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nilai BMI</th>
                        <th scope="col">Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Kurang dari 18,5</td>
                        <td>Kurus</td>
                    </tr>
                    <tr>
                        <td>18,5 sampai 24,9</td>
                        <td>Normal</td>
                    </tr>
                    <tr>
                        <td>25 sampai 29,9</td>
                        <td>Berat badan berlebih</td>
                    </tr>
                    <tr>
                        <td>30 atau lebih</td>
                        <td>Obesitas</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="tips">
            <h2>Tips hidup sehat</h2>
            <ul class="tips">
                <li>
                    <strong class="angka">150 menit</strong>
                    Bergerak aktif setiap minggu, minimal. Jalan cepat 30 menit selama 5 hari sudah cukup.
                </li>
                <li>
                    <strong class="angka">400 gram</strong>
                    Makan buah dan sayur setiap hari, minimal sebanyak ini.
                </li>
                <li>
                    <strong class="angka">5 gram</strong>
                    Batas garam per hari. Usahakan kurang dari ini, termasuk garam dari mi instan dan camilan.
                </li>
                <li>
                    <strong class="angka">7 jam</strong>
                    Tidur setiap malam, minimal, untuk usia 18 sampai 60 tahun.
                </li>
            </ul>
        </section>
    </main>

    <footer>
        <p>Daiva Fauzani Aqil Susilo, A12.2025.07429</p>
        <p>Sumber:
            <a href="https://www.cdc.gov/bmi/adult-calculator/bmi-categories.html">kategori BMI (CDC)</a>,
            <a href="https://www.who.int/news-room/fact-sheets/detail/physical-activity">aktivitas fisik (WHO)</a>,
            <a href="https://www.who.int/news-room/fact-sheets/detail/healthy-diet">pola makan (WHO)</a>,
            <a href="https://www.cdc.gov/sleep/about/index.html">tidur (CDC)</a>
        </p>
    </footer>
</body>

</html>
