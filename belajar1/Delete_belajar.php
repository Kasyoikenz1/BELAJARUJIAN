<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar1";

$delete = mysqli_connect ($host, $user, $pass, $database);
$hapus ="DELETE FROM kenbelajar WHERE no='$_GET[pilno]'";
if ($dataquery = mysqli_query($delete, $hapus)) {
echo "Data berhasil dihapus";

}

?>

<?! http://localhost/latphp/Delete_belajar.php?pilno=

