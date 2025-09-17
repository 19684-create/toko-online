<?php
session_start();
include 'includes/koneksi.php';

if (!isset($_POST['action'])) {
    header('Location: index.php');
    exit();
}

$action = $_POST['action'];

switch ($action) {
    case 'add':
        if (isset($_POST['produk_id']) && isset($_POST['jumlah'])) {
            $produk_id = (int)$_POST['produk_id'];
            $jumlah = (int)$_POST['jumlah'];

            if ($jumlah > 0) {
                // Cek stok produk
                $p_result = mysqli_query($koneksi, "SELECT stok FROM produk WHERE id = $produk_id");
                $produk = mysqli_fetch_assoc($p_result);

                if ($produk && $produk['stok'] >= $jumlah) {
                    // Jika keranjang belum ada, buat array baru
                    if (!isset($_SESSION['cart'])) {
                        $_SESSION['cart'] = [];
                    }

                    // Jika produk sudah ada di keranjang, tambahkan jumlahnya
                    if (isset($_SESSION['cart'][$produk_id])) {
                        $_SESSION['cart'][$produk_id]['jumlah'] += $jumlah;
                    } else {
                        // Jika belum ada, tambahkan produk baru ke keranjang
                        $_SESSION['cart'][$produk_id] = ['jumlah' => $jumlah];
                    }
                }
            }
        }
        header('Location: keranjang.php');
        break;

    case 'update':
        if (isset($_POST['jumlah'])) {
            foreach ($_POST['jumlah'] as $produk_id => $jumlah) {
                $produk_id = (int)$produk_id;
                $jumlah = (int)$jumlah;

                if ($jumlah > 0 && isset($_SESSION['cart'][$produk_id])) {
                    $_SESSION['cart'][$produk_id]['jumlah'] = $jumlah;
                } else {
                    // Jika jumlah 0 atau kurang, hapus item
                    unset($_SESSION['cart'][$produk_id]);
                }
            }
        }
        header('Location: keranjang.php');
        break;

    case 'remove':
        if (isset($_POST['produk_id'])) {
            $produk_id = (int)$_POST['produk_id'];
            unset($_SESSION['cart'][$produk_id]);
        }
        header('Location: keranjang.php');
        break;

    case 'clear':
        unset($_SESSION['cart']);
        header('Location: keranjang.php');
        break;

    default:
        header('Location: index.php');
}

exit();
?>
