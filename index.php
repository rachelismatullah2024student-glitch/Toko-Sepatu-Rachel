<?php
include 'koneksi.php';
session_start();

// Logika Tambah Produk
if (isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama']; $kat = $_POST['kategori']; $hrg = $_POST['harga'];
    $img = $_POST['img']; $tag = $_POST['tag']; $stok = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO produk (nama, kategori, harga, img, tag, stok) VALUES ('$nama', '$kat', '$hrg', '$img', '$tag', '$stok')");
}

// Logika Hapus Produk
if (isset($_GET['hapus']) && isset($_SESSION['is_admin'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id = $id");
    header("Location: index.php?page=admin");
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>FootVibe - Premium Shoe Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-bg { background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1460353581641-37baddab0fa2?q=80&w=2000'); background-size: cover; background-position: center; }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow-sm sticky top-0 z-50 px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="text-2xl font-black italic">FOOT<span class="text-orange-500">VIBE</span></a>
        <div class="flex gap-4">
            <a href="index.php" class="font-medium">Home</a>
            <a href="?page=admin" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">Admin</a>
            <?php if(isset($_SESSION['is_admin'])): ?> <a href="logout.php" class="text-red-500 text-sm py-2">Logout</a> <?php endif; ?>
        </div>
    </nav>

    <?php if ($page == 'home'): ?>
        <header class="hero-bg h-[400px] flex items-center justify-center text-center text-white">
            <div>
                <h1 class="text-5xl font-black mb-4">LANGKAH BERGAYA.</h1>
                <form action="index.php" method="GET" class="flex bg-white p-2 rounded-2xl">
                    <input type="text" name="search" placeholder="Cari sepatu..." class="px-4 py-2 text-black outline-none w-64">
                    <button class="bg-orange-500 px-6 py-2 rounded-xl font-bold">Cari</button>
                </form>
            </div>
        </header>

        <main class="max-w-7xl mx-auto p-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $products = mysqli_query($conn, "SELECT * FROM produk WHERE nama LIKE '%$search%'");
            while($item = mysqli_fetch_assoc($products)):
            ?>
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden group border hover:shadow-xl transition">
                <div class="h-64 bg-gray-100 overflow-hidden">
                    <img src="<?= $item['img'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="p-6">
                    <h4 class="font-bold text-xl"><?= $item['nama'] ?></h4>
                    <p class="text-orange-500 font-bold text-lg mt-2">Rp <?= number_format($item['harga'],0,',','.') ?></p>
                    <a href="transaksi.php?id=<?= $item['id'] ?>" class="block text-center bg-black text-white mt-4 py-3 rounded-xl font-bold hover:bg-orange-500 transition">Beli Sekarang</a>
                </div>
            </div>
            <?php endwhile; ?>
        </main>

    <?php elseif ($page == 'admin'): 
        if(!isset($_SESSION['is_admin'])) { header("Location: login.php"); exit; }
    ?>
        <div class="max-w-7xl mx-auto p-10 grid lg:grid-cols-3 gap-10">
            <div class="bg-white p-6 rounded-2xl shadow-md h-fit">
                <h3 class="font-bold text-xl mb-4">Tambah Sepatu</h3>
                <form method="POST" class="space-y-3">
                    <input type="hidden" name="tambah_produk">
                    <input type="text" name="nama" placeholder="Nama" required class="w-full p-2 border rounded-lg">
                    <select name="kategori" class="w-full p-2 border rounded-lg"><option>Pria</option><option>Wanita</option></select>
                    <input type="number" name="harga" placeholder="Harga" required class="w-full p-2 border rounded-lg">
                    <input type="number" name="stok" placeholder="Stok" required class="w-full p-2 border rounded-lg">
                    <input type="text" name="img" placeholder="URL Gambar" required class="w-full p-2 border rounded-lg">
                    <input type="text" name="tag" placeholder="Tag (HOT/NEW)" class="w-full p-2 border rounded-lg">
                    <button class="w-full bg-orange-500 text-white py-2 rounded-lg font-bold">Simpan</button>
                </form>
            </div>
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-md overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-100"><tr><th class="p-4">Produk</th><th class="p-4">Stok</th><th class="p-4">Harga</th><th class="p-4">Aksi</th></tr></thead>
                    <tbody>
                        <?php $res = mysqli_query($conn, "SELECT * FROM produk"); while($r = mysqli_fetch_assoc($res)): ?>
                        <tr class="border-b">
                            <td class="p-4 font-bold"><?= $r['nama'] ?></td>
                            <td class="p-4"><?= $r['stok'] ?></td>
                            <td class="p-4">Rp <?= number_format($r['harga'],0,',','.') ?></td>
                            <td class="p-4"><a href="?page=admin&hapus=<?= $r['id'] ?>" class="text-red-500"><i class="fa fa-trash"></i></a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="max-w-7xl mx-auto p-10 mt-10">
    <h3 class="font-bold text-2xl mb-6">Riwayat Transaksi Masuk</h3>
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-800 text-white">
                <a href="export_excel.php" class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold flex items-center gap-2 hover:bg-green-700 transition">
            <i class="fa fa-file-excel"></i> Export ke Excel
            </a>
                <tr>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Nama Produk</th>
                    <th class="p-4">Qty</th>
                    <th class="p-4">Total Bayar</th>
                    <th class="p-4">Metode</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $history = mysqli_query($conn, "SELECT transaksi.*, produk.nama FROM transaksi JOIN produk ON transaksi.id_produk = produk.id ORDER BY tanggal_transaksi DESC");
                while($h = mysqli_fetch_assoc($history)): 
                ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4"><?= $h['tanggal_transaksi'] ?></td>
                    <td class="p-4 font-bold"><?= $h['nama'] ?></td>
                    <td class="p-4"><?= $h['jumlah'] ?></td>
                    <td class="p-4 text-orange-600 font-bold">Rp <?= number_format($h['total_bayar'],0,',','.') ?></td>
                    <td class="p-4"><span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs uppercase"><?= $h['metode_pembayaran'] ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    </div>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>