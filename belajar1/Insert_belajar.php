
<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar1";

$connect = mysqli_connect($host, $user, $pass, $database);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil data dari Form_Validasion.php
$Nama = $Nama ?? '';
$Kelas = $Kelas ?? '';
$Id = $Id ?? '';
$Gambar = $Gambar ?? '';

// Menyimpan data ke database
$simpandb = "INSERT INTO kenbelajar
(Nama, Kelas, Id, Gambar)
VALUES ('$Nama', '$Kelas', '$Id', '$Gambar')";

if (mysqli_query($connect, $simpandb)) {
    echo "<br>Data sudah tersimpan";
} else {
    echo "Gagal menyimpan: " . mysqli_error($connect);
}

?>
