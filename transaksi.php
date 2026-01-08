<?php
include 'koneksi.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$p = mysqli_fetch_assoc($res);

$error_stok = "";

if (isset($_POST['bayar'])) {
    $qty = $_POST['qty'];
    $total = $p['harga'] * $qty;
    $metode = $_POST['metode'];
    
    // Validasi Stok
    if ($qty > $p['stok']) {
        $error_stok = "Maaf, stok tidak mencukupi!";
    } else {
        // Simpan Transaksi
        mysqli_query($conn, "INSERT INTO transaksi (id_produk, jumlah, total_bayar, metode_pembayaran) VALUES ('$id', '$qty', '$total', '$metode')");
        
        // Kurangi Stok di tabel produk
        mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id = $id");
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - FootVibe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 flex justify-center">
    <div class="bg-white p-8 rounded-3xl shadow-xl max-w-md w-full">
        <?php if(isset($sukses)): ?>
            <div class="text-center">
                <div class="bg-green-100 text-green-600 p-4 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-green-600">PEMBAYARAN BERHASIL!</h2>
                <p class="mt-4 text-gray-600">Terima kasih. Pesanan Anda sedang diproses.</p>
                <a href="index.php" class="block bg-black text-white mt-6 py-2 rounded-lg font-bold">Kembali ke Toko</a>
            </div>
        <?php else: ?>
            <h2 class="text-2xl font-bold mb-6 italic">CHECKOUT</h2>
            
            <?php if($error_stok): ?>
                <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4 text-sm font-bold"><?= $error_stok ?></div>
            <?php endif; ?>

            <div class="flex gap-4 mb-6 border-b pb-4">
                <img src="<?= $p['img'] ?>" class="w-20 h-20 object-cover rounded-lg">
                <div>
                    <h4 class="font-bold"><?= $p['nama'] ?></h4>
                    <p class="text-orange-500 font-bold">Rp <?= number_format($p['harga'],0,',','.') ?></p>
                    <p class="text-xs text-gray-500">Stok tersedia: <?= $p['stok'] ?></p>
                </div>
            </div>

            <form method="POST" class="space-y-4">
                <label class="block text-sm font-bold text-gray-700">Jumlah Beli</label>
                <input type="number" name="qty" value="1" min="1" max="<?= $p['stok'] ?>" class="w-full p-2 border rounded-lg" required>
                
                <label class="block text-sm font-bold text-gray-700">Metode Pembayaran</label>
                <select name="metode" class="w-full p-2 border rounded-lg">
                    <option>Transfer Bank BCA</option>
                    <option>GoPay / OVO</option>
                    <option>Tunai / COD</option>
                </select>

                <div class="bg-gray-50 p-4 rounded-xl mt-4">
                    <div class="flex justify-between text-sm">
                        <span>Harga Satuan</span>
                        <span>Rp <?= number_format($p['harga'],0,',','.') ?></span>
                    </div>
                </div>

                <button name="bayar" class="w-full bg-orange-500 text-white py-3 rounded-xl font-bold hover:bg-orange-600 transition">KONFIRMASI PEMBAYARAN</button>
                <a href="index.php" class="block text-center text-sm text-gray-500 mt-2">Batal</a>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>