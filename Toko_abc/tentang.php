<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami</title>
    <style>
        :root {
            --primary: #3a86ff;
            --primary-dark: #2667cc;
            --gradient: linear-gradient(135deg, var(--primary), var(--primary-dark));
            --shadow: 0 4px 12px rgba(58, 134, 255, 0.1);
            --shadow-hover: 0 8px 16px rgba(58, 134, 255, 0.2);
            --radius: 12px;
            --transition: all 0.25s cubic-bezier(0.65, 0.05, 0.36, 1);
        }
        
        body {
            font-family: 'Poppins', Arial, sans-serif;
            padding: 40px 20px;
            max-width: 800px;
            margin: auto;
            line-height: 1.8;
            background-color: #f8f9fa;
            color: #2a2a2a;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.2rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px;
        }
        .tentang {
            background-color: white;
            padding: 30px;
            border-radius: var(--radius);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .tentang:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-3px);
        }
        
        .tentang p {
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        
        .tentang p:last-child {
            margin-bottom: 0;
        }
        .kembali {
            display: inline-block;
            margin: 40px auto 0;
            text-decoration: none;
            padding: 12px 30px;
            background: var(--gradient);
            color: white;
            border-radius: var(--radius);
            transition: var(--transition);
            font-weight: 500;
            box-shadow: var(--shadow);
            border: none;
            cursor: pointer;
            max-width: 200px;
        }
        
        .kembali:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(58, 134, 255, 0.3);
        }
        
        @media (max-width: 768px) {
            h2 {
                font-size: 1.8rem;
            }
            
            .tentang {
                padding: 20px;
            }
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
    </style>
</head>
<body>

    <h2>Tentang Kami</h2>

    <div class="tentang">
        <p><strong>Toko ABC</strong> adalah toko online terpercaya yang menyediakan berbagai kebutuhan sehari-hari seperti pakaian, elektronik, aksesoris, perlengkapan rumah, hingga produk kesehatan.</p>
        
        <p>Kami berdiri sejak tahun 2020 dan berkomitmen untuk memberikan produk berkualitas dengan harga yang terjangkau. 
            Kepuasan pelanggan adalah prioritas utama kami, karena kami percaya bahwa kepercayaan dibangun dari pelayanan yang baik, dan pengalaman belanja yang menyenangkan.</p>
        
        <p>Kami juga terus berinovasi dalam menghadirkan produk terbaru dan menjangkau pelanggan dari berbagai daerah di Indonesia. Dengan sistem pemesanan yang mudah dan pengiriman yang cepat, 
            kami ingin menjadi bagian dari gaya hidup modern Anda.</p>
        
        <p>Terima kasih telah mengunjungi website kami. Selamat Berbelanja!</p>
    </div>

    <div style="text-align: center;">
        <a class="kembali" href="index.php">← Kembali ke Home</a>
    </div>

</body>
</html>
