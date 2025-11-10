<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h4>Nama : </h4><p><?= $nama = "Radjikin Septiawan";?></p>
<h4>NIM :</h4><p><?= $nim = 312410071?></p>
<h4>Matkul : </h4><p><?= $matkul = "Pemrograman Web1";?></p>

<form action="feature.php" method="POST">
    <label for="nama">Nama: </label>
    <input type="text" name="nama">
    <input type="submit" value="kirim">
</form>

<?php
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        echo 'Selamat Datang ' . $_POST["nama"];    
    }
?>
</body>
</html>
