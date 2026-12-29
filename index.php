<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator BMI dan Tips Hidup Sehat</title>
</head>

<body>
    <header>
        <a href="index.php">Kalkulator BMI</a>
    </header>

    <main>
        <section>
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
    </main>

    <footer>
        <p>Daiva Fauzani Aqil Susilo, A12.2025.07429</p>
    </footer>
</body>

</html>
