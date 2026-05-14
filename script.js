document.addEventListener("DOMContentLoaded", function () {
  tampilData();

  document
    .getElementById("formPengeluaran")
    .addEventListener("submit", function (e) {
      e.preventDefault();

      let id = document.getElementById("id").value;
      let tanggal = document.getElementById("tanggal").value;
      let kategori = document.getElementById("kategori").value;
      let keterangan = document.getElementById("keterangan").value;
      let jumlah = document.getElementById("jumlah").value;

      let url = id === "" ? "tambah.php" : "edit.php";

      fetch(url, {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body:
          "id=" +
          id +
          "&tanggal=" +
          tanggal +
          "&kategori=" +
          kategori +
          "&keterangan=" +
          keterangan +
          "&jumlah=" +
          jumlah,
      })
        .then((response) => response.text())

        .then((data) => {
          alert(data);

          document.getElementById("formPengeluaran").reset();

          tampilData();
        });
    });
});

function tampilData() {
  fetch("tampil.php")
    .then((response) => response.text())
    .then((data) => {
      document.getElementById("dataPengeluaran").innerHTML = data;
    });

  fetch("total.php")
    .then((response) => response.text())
    .then((data) => {
      let total = document.getElementById("totalPengeluaran");

      if (total) {
        total.innerHTML = data;
      }
    });
}

function hapusData(id) {
  if (confirm("Yakin ingin menghapus?")) {
    fetch("hapus.php?id=" + id)
      .then((response) => response.text())

      .then((data) => {
        alert(data);

        tampilData();
      });
  }
}

function editData(id, tanggal, kategori, keterangan, jumlah) {
  document.getElementById("id").value = id;
  document.getElementById("tanggal").value = tanggal;
  document.getElementById("kategori").value = kategori;
  document.getElementById("keterangan").value = keterangan;
  document.getElementById("jumlah").value = jumlah;
}
