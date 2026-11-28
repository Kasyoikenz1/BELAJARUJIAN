
<?php

$Nama = $errornama = "";
$Kelas = $errorkelas = "";
$Id = $errorId = "";
$Gambar = $errorgambar = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST['Nama'])) {
        $errornama = "Nama belum diisi";
    } else {
        $Nama = ($_POST['Nama']);
    }

    if (empty($_POST['Kelas'])) {
        $errorkelas = "Kelas belum diisi";
    } else {
        $Kelas =($_POST['Kelas']);
    }

    if (empty($_POST['Id'])) {
        $errorId = "Id belum diisi";
    } else {
        $Id =($_POST['Id']);
    }

     if (!isset($_FILES['Gambar']) ||
        $_FILES['Gambar']['error'] != UPLOAD_ERR_OK) {

        $errorgambar = "Gambar belum dipilih atau gagal diupload!";

    } else {

        $uploads_dir = "Tempat Gambar/";

        if (!is_dir($uploads_dir)) {
            mkdir($uploads_dir, 0755, true);
        }

        $tmp_name = $_FILES['Gambar']['tmp_name'];
        $Gambar = basename($_FILES['Gambar']['name']);

        if ($Nama != "" && $Kelas != "" && $Id != "") {

            if (move_uploaded_file($tmp_name, $uploads_dir . $Gambar)) {

                echo "File berhasil diupload!";

                include "Insert_belajar.php";

            } else {
                $errorgambar = "File gagal diupload!";
            }
        }
    }
}
   
?>


<form method="POST" action="?" enctype="multipart/form-data">
    Nama: <input type="text" name="Nama"> <?php echo $errornama ?>
    <span class="error"></span>
    <br><br>

    Kelas: <input type="text" name="Kelas"> <?php echo $errorkelas ?>
    <span class="error"></span>
    <br><br>

    Your ID:
    <input type="text" name="Id"> <?php echo $errorId ?>
    <br><br>

    Foto :
    <input type="file" name="Gambar" id="Gambar"> <?php echo $errorgambar ?> <
    <br><br>

      <input type="submit" name="submit" value="submit">
    <br><br>


</form>

<?php
echo "<h2>Your Input:</h2>";
echo "<br>";
echo $Nama;
echo "<br>";
echo $Kelas;
echo "<br>";
echo $Id;
echo "<br>";
echo $Gambar;
echo "<br>";

?>