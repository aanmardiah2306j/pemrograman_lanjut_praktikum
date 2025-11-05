<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Direktori Skincare Balikpapan' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        .container { width: 90%; max-width: 1200px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        header { 
            background-color: maroon; /* UBAH: Hijau ke Maroon */
            color: white; 
            padding: 15px 0; 
            text-align: center; 
            margin-bottom: 20px; 
        }
        header a { color: white; text-decoration: none; padding: 10px 15px; display: inline-block; }
        nav { margin-top: 10px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        nav a { margin: 0 10px; }
        nav .admin-link { 
            background-color: maroon; /* UBAH: Biru ke Pink (untuk tombol admin) */
            color: white; 
            padding: 5px 10px; 
            border-radius: 4px; 
            font-size: 0.9em; 
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: red; background-color: #fdd; padding: 10px; border: 1px solid red; border-radius: 4px; margin-bottom: 15px; }
        .success { color: green; background-color: #dfd; padding: 10px; border: 1px solid green; border-radius: 4px; margin-bottom: 15px; }
        .search-form { display: flex; margin-bottom: 20px; }
        .search-form input[type="text"] { padding: 8px; border: 1px solid #ccc; flex-grow: 1; margin-right: 10px; }
        .search-form button { 
            padding: 8px 15px; 
            background-color: maroon; /* UBAH: Hijau ke Maroon (untuk tombol Cari) */
            color: white; 
            border: none; 
            cursor: pointer; 
            border-radius: 4px; 
        }
        /* Form Styling */
        form label { display: block; margin-top: 10px; font-weight: bold; }
        form input[type="text"], form input[type="number"], form input[type="email"], 
        form input[type="time"], form input[type="date"], form textarea, form select {
            width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px;
        }
        form button[type="submit"] { 
            background-color: burgundy; /* UBAH: Biru ke Pink (untuk tombol Simpan) */
            color: white; 
            padding: 10px 15px; 
            border: none; 
            cursor: pointer; 
            margin-top: 15px; 
            border-radius: 4px; 
        }
        .rating-stars { color: gold; font-size: 1.2em; }
    </style>
</head>
<body>
    <header>
        <h1>Toko Skincare Balikpapan</h1>
        <nav>
            <a href="index.php?c=toko">Daftar Toko</a>
            <a href="index.php?c=toko&a=form">Rekomendasikan Toko</a>
            |
            <a href="index.php?c=pemilik" class="admin-link">Pemilik</a>
            <a href="index.php?c=lokasi" class="admin-link">Lokasi</a>
            <a href="index.php?c=produk" class="admin-link">Produk</a>
        </nav>
    </header>
    <div class="container">