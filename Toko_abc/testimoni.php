<?php
session_start();

// Testimoni awal (default)
$testimoni_default = [
    ["nama" => "Aditya Fajra Maulana", "pesan" => "Produk yang dibeli sangat bagus dan pengirimannya cepat!"],
    ["nama" => "Salsabila Adinda", "pesan" => "Pelayanan sangat ramah dan responsif. Terima kasih toko ABC!"],
    ["nama" => "Anandika Fajra", "pesan" => "Sudah belanja beberapa kali, selalu puas dengan kualitasnya."],
    ["nama" => "Radif Khalid", "pesan" => "Harganya terjangkau dan barangnya sesuai deskripsi"],
    ["nama" => "Linda Fauziah", "pesan" => "Suka banget belanja disini, banyak pilihan produk menarik!"],
    ["nama" => "Nofrichan", "pesan" => "Packing rapi dan aman, recommended banget!"],
    ["nama" => "Muh. Ozil", "pesan" => "Akhirnya nemu toko online yang amanah dan terpercaya"],
    ["nama" => "Fernando", "pesan" => "Terima kasih, barang sampai dengan selamat dan cepat"],
    ["nama" => "Atang", "pesan" => "Toko ABC benar-benar memuaskan pelanggannya."],
    ["nama" => "Hengki", "pesan" => "Saya kasih bintang 5 buat toko ini!"],
];

// Inisialisasi session testimoni baru 
if (!isset($_SESSION['testimoni_baru'])) {
    $_SESSION['testimoni_baru'] = [];
}

// Menyimpan testimoni baru dari form 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $pesan = htmlspecialchars(trim($_POST['pesan']));

    if (!empty($nama) && !empty($pesan)) {
        $_SESSION['testimoni_baru'][] = ["nama" => $nama, "pesan" => $pesan];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Testimoni Pelanggan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            max-width: 900px;
            margin: auto;
            background-color: #f8f8f8;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .testimoni-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .nama {
            font-weight: bold;
            color: #333;
        }
        .pesan {
            font-style: italic;
            color: #555;
            margin-top: 10px; 
        }
        form {
            background-color: white;
            padding: 20px;
            margin-top: 40px; 
            border-radius: 10px;
            box-shadow: 0 20px 10px rgba(0,0,0,0.05);
        }
        input,textarea {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .kembali {
            display: block;
            text-align: center;
            margin-top: 40px;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
        }
        .kembali:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Testimoni Pelanggan</h2>

    <!-- Testimoni default + baru -->
    <div class="testimoni-container">
        <?php
        $semua_testimoni = array_merge($testimoni_default, $_SESSION['testimoni_baru']);
        foreach ($semua_testimoni as $item):
        ?>
        <div class="card">
            <div class="nama"><?= $item['nama']; ?></div>
            <div class="pesan"><?= $item['pesan']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Form input testimoni -->
    <form method="POST" action="">
        <h3>Kirim Testimoni Anda</h3>
        <input type="text" name="nama" placeholder="Nama Anda" required>
        <textarea name="pesan" rows="4" placeholder="Tulis testimoni Anda.." required></textarea>
        <button type="submit">Kirim</button>
    </form>

    <a class="kembali" href="index.php">Kembali ke Home</a>
</body>
</html>