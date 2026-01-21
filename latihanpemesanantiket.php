<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pemesanan Tiket</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }
    h2 {
      text-align: center;
    }
    form, .output {
      max-width: 400px;
      margin: auto;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    label {
      display: block;
      margin-top: 10px;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
    }
    button {
      margin-top: 15px;
      padding: 10px;
      width: 48%;
    }
    .output {
      margin-top: 30px;
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>

<h2>PEMESANAN TIKET ONLINE<br>JAKARTA - MALAYSIA</h2>

<form id="ticketForm">
  <label>Nama:</label>
  <input type="text" id="nama" required>

  <label>Kode Pesawat:</label>
  <select id="kode">
    <option value="GRD">GRD - Garuda</option>
    <option value="MPT">MPT - Merpati</option>
    <option value="BTV">BTV - Batavia</option>
  </select>

  <label>Kelas:</label>
  <select id="kelas">
    <option value="Eksekutif">Eksekutif</option>
    <option value="Bisnis">Bisnis</option>
    <option value="Ekonomi">Ekonomi</option>
  </select>

  <label>Jumlah Tiket:</label>
  <input type="number" id="jumlah" min="1" required>

  <button type="submit">SIMPAN</button>
  <button type="reset">BATAL</button>
</form>

<div class="output" id="hasil"></div>

<script>
  const hargaTiket = {
    GRD: { Eksekutif: 1500000, Bisnis: 900000, Ekonomi: 500000 },
    MPT: { Eksekutif: 1200000, Bisnis: 800000, Ekonomi: 400000 },
    BTV: { Eksekutif: 1000000, Bisnis: 700000, Ekonomi: 300000 }
  };

  const namaPesawat = {
    GRD: "Garuda",
    MPT: "Merpati",
    BTV: "Batavia"
  };

  document.getElementById("ticketForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const nama = document.getElementById("nama").value;
    const kode = document.getElementById("kode").value;
    const kelas = document.getElementById("kelas").value;
    const jumlah = parseInt(document.getElementById("jumlah").value);
    const harga = hargaTiket[kode][kelas];
    const total = harga * jumlah;

    document.getElementById("hasil").innerHTML = `
      <strong>Nama:</strong> ${nama}<br>
      <strong>Nama Pesawat:</strong> ${namaPesawat[kode]}<br>
      <strong>Kelas:</strong> ${kelas}<br>
      <strong>Harga Tiket:</strong> ${harga}<br>
      <strong>Jumlah Tiket:</strong> ${jumlah}<br>
      <strong>Total Bayar:</strong> ${total}
    `;
  });
</script>

</body>
</html>