<!DOCTYPE html>
<html>
    <head>
        <title>Website Penjualan Toko ABC</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>

    <body>
        <header>
            <h1>WEBSITE PENJUALAN TOKO "ABC"</h1>
        </header>

    <!--isi menu list-->
    <div class="container">
        <!--Menu kebawah side bar-->
        <nav class="sidebar">
        <!--memberikan list dan link nya sekaligus-->
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="tentang.php">Tentang Kami</a></li>
            <li><a href="kontak.php">Kontak</a></li>
            <li><a href="testimoni.php">Testimoni Pengguna</a></li>
            <li><a href="keranjang.php">Keranjang Belanja</a></li>
            <li><a href="checkout.php">Checkout Keranjang Belanja</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Daftar</a></li>
        </ul>
    </nav>

    <!--membuat isi konten (ditengah ke 1)-->
    <main class="content">
        <!--kita beri warna agar kelihatan beda warna dan kelihatan sama konten-->
        <section class="warna1">
            <p>
                Toko ABC adalah solusi belanja online yang menyediakan berbagai produk kebutuhan
                sehari-hari, mulai dari alat rumah tangga, fashion, elektronik, hingga produk digital.
            </p>
            <p>
            Kami berkomitmen untuk memberikan pelayanan terbaik, harga yang kompetitif dan pengiriman
            cepat ke seluruh Indonesia.
            </p>
        </section>

    <!--membuat isi konten (ditengah ke 2)-->
    <section class="warna2">
        <h2>Tentang Kami</h2>
        <p>
            Jelajahi koleksi produk unggulan kami, temukan promo menarik setiap hari, dan nikmati pengalaman 
            belanja yang mudah dan aman.
            Klik Menu <!--kita tebalkan kata produk--> <strong>Produk</strong> untuk mulai melihat semua 
            kategori barang yang kami tawarkan.
        </p>
    </section>

    <!--membuat isi konten (ditengah ke 3)-->
    <section class="warna3">
        <h2>Produk-Produk Unggulan Kami</h2>
        <div class="produk-kolom">
            <!--ini untuk isi produk 1 yang tidak terhubung ke database-->
            <!--produk1-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="kaos_polos.jpg" width="100" alt="Kaos Polos Pria">
                <!--kita beri nama produk kita-->
                <h3>Kaos Polos Pria</h3> 
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Nyaman dipakai, bahan cotton combed 100%</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 45.000</strong></p>
            <!--akhiri sesi div-->
            </div>
        <!--lanjutkan mengisi data produk sampai 10-->
        <!--produk2-->
        <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="headset.jpg" width="100" alt="headsetbluetooth">
                <!--kita beri nama produk kita-->
                <h3>Headset Bluetoooth</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Suara jernih, Tahan lama, stylish</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 110.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk3-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="thumbler.jpg" width="100" alt="Tumbler Stainless 500ml">
                <!--kita beri nama produk kita-->
                <h3>Tumbler Stainless</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Tahan panas dan dingin, cocok untuk kerja</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 70.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk4-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="mouse.jpg" width="100" alt="Mouse Wireles">
                <!--kita beri nama produk kita-->
                <h3>Mouse Wireles</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Ekonomis dan Praktis, dan tanpa kabel pastinya</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 150.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk5-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="jamdinding.jpg" width="100" alt="Jam Dinding">
                <!--kita beri nama produk kita-->
                <h3>Jam Dinding</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Desain Modern, cocok untuk ruangan rumah anda</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 60.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk6-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="lampuled.jpg" width="100" alt="Lampu LED">
                <!--kita beri nama produk kita-->
                <h3>Lampu LED</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Kecil dan praktis, Bisa dicolok ke laptop atau powerbank</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 15.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk7-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="dompet.jpg" width="100" alt="Dompet Kulit">
                <!--kita beri nama produk kita-->
                <h3>Dompet Kulit Pria</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Bahan Kulit asli, desain elegan dan awet</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 85.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk8-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="sendal.jpg" width="100" alt="Sandal Wanita">
                <!--kita beri nama produk kita-->
                <h3>Sandal Wanita Fashion</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Modis dan nyaman dipakai untuk berbagai aktivitas</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 55.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk9-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="powerbank.jpg" width="100" alt="Power Bank">
                <!--kita beri nama produk kita-->
                <h3>Power Bank 10.000mAh</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Pengisian cepat untuk semua jenis smartphone</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 125.000</strong></p>
            <!--akhiri sesi div-->
            </div>
            <!--produk10-->
            <div class="produk">
                <!--memasukkan gambar ke web kita-->
                <img src="notebook.jpg" width="100" alt="Notebook A5">
                <!--kita beri nama produk kita-->
                <h3>Notebook A5 200 Halaman</h3>
                <!--membrikan keterangan untuk gambar tersebut-->
                <p>Kertas tebal, cocok untuk mencatat kuliah atau kerja</p>
                <!--tebalkan harganya-->
                <p><strong>Rp 20.000</strong></p>
            <!--akhiri sesi div-->
            </div>
        </div>
    </section>
    </main>
    </div>

    <!--membuat identitas website-->
    <footer>
        &copy; <?=date("Y")?> Adriyan Maulana Hajid SI 4, Nobp:24101152610115 ,ALL Rights reserved.
    </footer>
    </body>
</html>


