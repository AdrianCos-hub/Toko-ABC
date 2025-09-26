<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk</title>
    <style>
        :root {
            --primary: #3a86ff;
            --primary-dark: #2667cc;
            --gradient: linear-gradient(135deg, var(--primary), var(--primary-dark));
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            --radius: 12px;
            --transition: all 0.25s cubic-bezier(0.65, 0.05, 0.36, 1);
        }
        
        body {
            font-family: 'Poppins', Arial, sans-serif;
            padding: 40px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.2rem;
            color: #2a2a2a;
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
        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .kategori {
            background-color: white;
            border-radius: var(--radius);
            padding: 25px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .kategori:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .kategori a {
            text-decoration: none;
            color: #2a2a2a;
            font-weight: 600;
            font-size: 1.1rem;
            position: relative;
            z-index: 2;
            display: block;
            padding: 10px;
            transition: var(--transition);
        }
        
        .kategori::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            opacity: 0;
            transition: var(--transition);
        }
        
        .kategori:hover::before {
            opacity: 0.05;
        }
        
        .kategori:hover a {
            color: var(--primary-dark);
        }
        .kembali {
            display: inline-block;
            text-align: center;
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
            box-shadow: 0 6px 20px rgba(58, 134, 255, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 30px 20px;
            }
            
            h2 {
                font-size: 1.8rem;
                margin-bottom: 25px;
            }
            
            .kategori-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .kategori-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            h2 {
                font-size: 1.6rem;
            }
            
            .kembali {
                padding: 10px 20px;
            }
        }
        
        /* Font Import */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
    </style>
</head>
<body>
    <h2>Kategori Produk</h2>
    <div class="kategori-grid">
        <div class="kategori"><a href="produk.php?kategori=Elektronik">Elektronik</a></div>
        <div class="kategori"><a href="produk.php?kategori=Fashion%20pria">Fashion Pria</a></div>
        <div class="kategori"><a href="produk.php?kategori=Fashion%20wanita">Fashion Wanita</a></div>
        <div class="kategori"><a href="produk.php?kategori=Aksesoris">Aksesoris</a></div>
        <div class="kategori"><a href="produk.php?kategori=Peralatan%20Rumah">Peralatan Rumah</a></div>
        <div class="kategori"><a href="produk.php?kategori=Kecantikan">Kecantikan</a></div>
        <div class="kategori"><a href="produk.php?kategori=Perlengkapan%20Kantor">Perlengkapan Kantor</a></div>
        <div class="kategori"><a href="produk.php?kategori=Mainan%20dan%20Hobi">Mainan & Hobi</a></div>
    </div>

    <a class="kembali" href="index.php">Kembali ke Home</a>
</body>
</html>
