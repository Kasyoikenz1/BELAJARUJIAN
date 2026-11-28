
<table border="3">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Id</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar1";

$connect = mysqli_connect($host, $user, $pass, $database);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$tbl = "SELECT * FROM kenbelajar";

$datares = mysqli_query($connect, $tbl);

if ($datares) {

    while ($dattbl = mysqli_fetch_array($datares)) {

        $gambar = basename($dattbl['Gambar']);

        $lokasi = __DIR__ . "/Tempat Gambar/" . $gambar;

        echo "<tr>";

        echo "<td>" . $dattbl[0] . "</td>";
        echo "<td>" . $dattbl[1] . "</td>";
        echo "<td>" . $dattbl[2] . "</td>";
        echo "<td>" . $dattbl[3] . "</td>";

        // Menampilkan gambar
        echo "<td>";

        if (!empty($gambar) && file_exists($lokasi)) {

            echo "<img src='Tempat Gambar/" .
            rawurlencode($gambar) .
            "' width='80' height='80' style='object-fit:cover;'>";

        } else {

            echo "Tidak ada gambar";

        }

        echo "</td>";

        // Tombol hapus
        echo "<td>
        <a href='Delete_belajar.php?pilno=" .
        $dattbl[0] . "'>HAPUS</a>
        </td>";

        echo "</tr>";

    }

}

?>

</table>
