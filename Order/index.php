<?php
include '../connection/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Order Food - Multi Menu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
  <link rel="stylesheet" href="./style.css" />
</head>

<body>
  <?php include '../components/navbar.php'; ?>

  <div class="order-wrapper">
    <div class="order-image" aria-label="Gambar pelayan restoran"></div>

    <div class="order-form">
      <h1>Form <span>Pemesanan</span></h1>
      <form action="submit_order.php" method="POST" id="orderForm">
        <label for="nama">Nama Lengkap:</label>
        <input type="text" id="nama" name="nama" required />

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required />

        <label for="no_hp">No HP:</label>
        <input type="tel" id="no_hp" name="no_hp" required />

        <hr style="margin: 20px 0" />

        <label for="nama_makanan">Pilihan Menu:</label>
        <select id="nama_makanan" name="nama_makanan_single">
          <option value="">-- Pilih Menu --</option>
          <?php
          $menu = mysqli_query($conn, "SELECT * FROM menu");
          while ($row = mysqli_fetch_array($menu)) :
          ?>
            <option value="<?= $row['nama'] ?>" data-harga="<?= $row['harga'] ?>">
              <?= $row['nama'] . ' - Rp ' . number_format($row['harga'], 0, ',', '.') ?>
            </option>
          <?php endwhile; ?>
        </select>

        <label for="jumlah_order">Jumlah Pesanan:</label>
        <input type="number" id="jumlah_order" name="jumlah_order_single" min="1" value="1" />

        <button type="button" class="btn-add-item" id="btnAddItem">+ Tambah ke Pesanan</button>

        <table id="orderTable" style="display: none;">
          <thead>
            <tr>
              <th>Menu</th>
              <th>Jumlah</th>
              <th>Harga Satuan</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>

        <div class="total-price" id="totalPriceContainer" style="display: none;">
          <span>Total Harga:</span>
          <span id="totalHarga">Rp 0</span>
        </div>

        <div id="hiddenInputsContainer"></div>

        <label for="alamat" style="margin-top: 20px;">Alamat Pengiriman:</label>
        <textarea id="alamat" name="alamat" required></textarea>

        <!-- Pembayaran dengan QR Wallet -->
        <label for="metode_pembayaran">Metode Pembayaran:</label>
        <select id="metode_pembayaran" name="metode_pembayaran" required>
          <option value="">-- Pilih Metode --</option>
          <option value="QR Wallet">QR Wallet (QRIS/OVO/DANA)</option>
        </select>

        <div id="qrSection" style="display: none; margin: 20px 0;">
          <p>Silakan scan QR Code di bawah ini untuk melakukan pembayaran:</p>
          <img src="../assets/qr_wallet_example.png" alt="QR Wallet" style="max-width: 300px; border: 1px solid #ccc;" />
          <p><strong>Catatan:</strong> Masukkan Nama Pengirim sesuai akun dompet digital Anda di bawah ini:</p>
          <input type="text" name="nama_pengirim" placeholder="Nama Pengirim (Akun Wallet)" />
        </div>

        <button type="submit" class="btn-submit">Order Now</button>
      </form>
    </div>
  </div>

  <script>
    function formatRupiah(angka) {
      return "Rp " + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    const selectMenu = document.getElementById("nama_makanan");
    const jumlahInput = document.getElementById("jumlah_order");
    const btnAddItem = document.getElementById("btnAddItem");
    const orderTable = document.getElementById("orderTable");
    const orderTableBody = orderTable.querySelector("tbody");
    const totalHargaSpan = document.getElementById("totalHarga");
    const totalPriceContainer = document.getElementById("totalPriceContainer");
    const hiddenInputsContainer = document.getElementById("hiddenInputsContainer");
    const metodeSelect = document.getElementById("metode_pembayaran");
    const qrSection = document.getElementById("qrSection");

    let orderItems = [];

    function updateOrderTable() {
      orderTableBody.innerHTML = "";
      hiddenInputsContainer.innerHTML = "";

      if (orderItems.length === 0) {
        orderTable.style.display = "none";
        totalPriceContainer.style.display = "none";
        return;
      }

      orderTable.style.display = "table";
      totalPriceContainer.style.display = "flex";

      let totalHarga = 0;

      orderItems.forEach((item, index) => {
        const subtotal = item.harga * item.jumlah;
        totalHarga += subtotal;

        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${item.nama}</td>
          <td>${item.jumlah}</td>
          <td>${formatRupiah(item.harga)}</td>
          <td>${formatRupiah(subtotal)}</td>
          <td><button type="button" class="btn-remove" data-index="${index}">Hapus</button></td>
        `;
        orderTableBody.appendChild(tr);

        hiddenInputsContainer.innerHTML += `
          <input type="hidden" name="nama_makanan[]" value="${item.nama}" />
          <input type="hidden" name="jumlah_order[]" value="${item.jumlah}" />
          <input type="hidden" name="harga_satuan[]" value="${item.harga}" />
        `;
      });

      totalHargaSpan.textContent = formatRupiah(totalHarga);

      const btnsRemove = orderTableBody.querySelectorAll(".btn-remove");
      btnsRemove.forEach((btn) => {
        btn.addEventListener("click", (e) => {
          const idx = parseInt(e.target.getAttribute("data-index"));
          orderItems.splice(idx, 1);
          updateOrderTable();
        });
      });
    }

    btnAddItem.addEventListener("click", () => {
      const nama = selectMenu.value;
      const selectedOption = selectMenu.options[selectMenu.selectedIndex];
      const harga = parseInt(selectedOption.getAttribute("data-harga")) || 0;
      const jumlah = parseInt(jumlahInput.value);

      if (!nama) {
        alert("Silakan pilih menu makanan terlebih dahulu.");
        return;
      }
      if (!jumlah || jumlah < 1) {
        alert("Jumlah pesanan harus minimal 1.");
        return;
      }

      const existingIndex = orderItems.findIndex(item => item.nama === nama);
      if (existingIndex >= 0) {
        orderItems[existingIndex].jumlah += jumlah;
      } else {
        orderItems.push({ nama, jumlah, harga });
      }

      jumlahInput.value = 1;
      selectMenu.selectedIndex = 0;

      updateOrderTable();
    });

    metodeSelect.addEventListener("change", () => {
      qrSection.style.display = metodeSelect.value === "QR Wallet" ? "block" : "none";
    });

    updateOrderTable();
  </script>
</body>
</html>
