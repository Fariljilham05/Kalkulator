<?php
// Variabel untuk menyimpan hasil perhitungan
$hasil = "";

// Variabel untuk menyimpan nama operasi
$operator_text = "";

// Mengecek apakah tombol "Hitung" sudah ditekan
if (isset($_POST['proses'])) {

    // Mengambil nilai angka pertama dari form
    $angka1 = $_POST['angka1'];

    // Mengambil nilai angka kedua dari form
    $angka2 = $_POST['angka2'];

    // Mengambil operator yang dipilih
    $operator = $_POST['operator'];

    // Percabangan untuk menentukan operasi perhitungan
    if ($operator == "tambah") {
        $hasil = $angka1 + $angka2;
        $operator_text = "Penambahan";

    } elseif ($operator == "kurang") {
        $hasil = $angka1 - $angka2;
        $operator_text = "Pengurangan";

    } elseif ($operator == "kali") {
        $hasil = $angka1 * $angka2;
        $operator_text = "Perkalian";

    } elseif ($operator == "bagi") {

        // Validasi agar tidak terjadi pembagian dengan nol
        if ($angka2 == 0) {
            $hasil = "Error: Pembagian dengan nol";
        } else {
            $hasil = $angka1 / $angka2;
        }
        $operator_text = "Pembagian";

    } elseif ($operator == "modulus") {

        // Validasi agar tidak terjadi modulus dengan nol
        if ($angka2 == 0) {
            $hasil = "Error: Modulus dengan nol";
        } else {
            $hasil = $angka1 % $angka2;
        }
        $operator_text = "Modulus";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator sirkel F1</title>

    <style>
        body {
            background-color: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            width: 360px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hasil {
            margin-top: 20px;
            padding: 12px;
            background-color: #e9fff2;
            border: 1px solid #00c853;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            color: #2e7d32;
        }
    </style>


</head>

<body>

<div class="container">
    <center><h2>Kalkulator Simpel</h2></center>
<br>
    <!-- Form menggunakan metode POST -->
    <form method="post">

        <!-- Input angka pertama -->
        <label>Input Angka Pertama</label>
        <input type="number" name="angka1" required>

        <!-- Input angka kedua -->
        <label>Input Angka Kedua</label>
        <input type="number" name="angka2" required>

        <!-- Pilihan operasi -->
        <label>Pilih salah satu operasi Perhitungan</label>
        <select name="operator" required>
            <option value="tambah">Penambahan</option>
            <option value="kurang">Pengurangan</option>
            <option value="kali">Perkalian</option>
            <option value="bagi">Pembagian</option>
            <option value="modulus">Modulus</option>
        </select>

        <!-- Tombol untuk memproses perhitungan -->
        <button type="submit" name="proses">Hitung Hasil</button>
    </form>

    <!-- Menampilkan hasil jika sudah dihitung -->
    <?php if ($hasil !== "") { ?>
        <div class="hasil">
            Operasi: <?php echo $operator_text; ?><br>
            Hasil dari <?php echo $operator_text; "angka1" !== "angka2"  ?>
            : <?php echo $hasil; ?>
        </div>
    <?php } ?>
</div>

</body>
</html>
