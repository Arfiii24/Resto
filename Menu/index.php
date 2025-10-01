<?php include '../connection/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Resto Nusantara  - Menu</title>
  <link rel="stylesheet" type="text/css" href="./style.css">
</head>

<body>
  <?php include '../components/navbar.php'; ?>

  <main class="menu-container">
    <section class="menu-category">
      <h2 class="menu-title">Makanan</h2>
      <div class="menu-list">
        <?php
        $query_makanan = mysqli_query($conn, "SELECT * FROM menu WHERE kategori = 'Makanan'");
        while ($item = mysqli_fetch_array($query_makanan)) :
        ?>
          <article class="menu-item">
            <img src="../images/<?= $item["gambar"] ?>" alt="<?= $item["nama"] ?>">
            <h3><?= $item["nama"] ?></h3>
            <p class="price">Rp.<?= $item["harga"] ?></p>
            <a href="../Order/?order=<?= $item["id"] ?>" class="btn-order">Pesan Sekarang</a>
          </article>
        <?php endwhile; ?>
      </div>
    </section>

    <section class="menu-category">
      <h2 class="menu-title">Minuman</h2>
      <div class="menu-list">
        <?php
        $query_minuman = mysqli_query($conn, "SELECT * FROM menu WHERE kategori = 'Minuman'");
        while ($item = mysqli_fetch_array($query_minuman)) :
        ?>
          <article class="menu-item">
            <img src="../images/<?= $item["gambar"] ?>" alt="<?= $item["nama"] ?>">
            <h3><?= $item["nama"] ?></h3>
            <p class="price">Rp.<?= $item["harga"] ?></p>
            <a href="../Order/?order=<?= $item["id"] ?>" class="btn-order">Pesan Sekarang</a>
          </article>
        <?php endwhile; ?>
      </div>
    </section>
  </main>

</body>

</html>