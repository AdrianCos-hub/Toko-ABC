<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            max-width: 800px;
            margin: auto;
            line-height: 1.6; /* Fixed line-height */
            background-color: #f5f5f5; /* Added background color for better contrast */
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333; /* Improved heading color */
        }
        .kontak-info {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
        }
        .form-kontak {
            background-color: #f1f1f1;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
        }
        input[type=text], input[type=email], textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease; /* Added transition for smooth effect */
        }
        button:hover {
            background-color: #0056b3;
        }
        .kembali {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            transition: background-color 0.3s ease; /* Added transition for smooth effect */
        }
        .kembali:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Hubungi Kami</h2>
    <div class="kontak-info">
        <p><strong>Toko ABC</strong></p>
        <p>Komplek Unand. 10, Padang, Sumatera Barat</p>
        <p>Email: <a href="mailto:adriyanmaulanahajid@gmail.com">adriyanmaulanahajid@gmail.com</a></p>
        <p>Telepon/WA: 0822-8410-1234</p>
        <p>Instagram: <a href="https://instagram.com/tokoabc" target="_blank">@tokoabc</a></p>
    </div>

    <div class="form-kontak">
        <h3>Formulir Pesan Singkat</h3>
        <form method="POST" action="">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="pesan">Pesan:</label>
            <textarea id="pesan" name="pesan" rows="5" required></textarea>
            <button type="submit" name="kirim">Kirim</button>
        </form>
    </div>

    <div style="text-align: center;">
        <a class="kembali" href="index.php">Kembali ke Home</a>
    </div>
</body>
</html>
