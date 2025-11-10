<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
    $gaji = 100000;
    $pajak = 0.1;
    $thp = $gaji - ($gaji*$pajak);
    echo "GAJI SEBELUM PAJAK = Rp. $gaji";
    echo "GAJI SETELAH PAJAK = Rp. $thp"
    ?>
    <br>

    <?php
    $nama_hari = date("l");
if ($nama_hari == "Sunday") {
    echo "Minggu";
} elseif ($nama_hari == "Monday") {
    echo "Senin";
} else {
    echo "Selasa";
}

$nama_hari = date("l");
switch ($nama_hari) {
case "Sunday":
    echo "Minggu";
    break;
case "Monday":
    echo "Senin";
    break;
case "Tuesday":
    echo "Selasa";
    break;
default:
    echo "Sabtu";
}

echo "Perulangan 1 sampai 10 <br />";
for ($i=1; $i<=10; $i++) {
    echo "Perulangan ke: " . $i . '<br />';
}
echo "Perulangan Menurun dari 10 ke 1 <br />";
for ($i=10; $i>=1; $i--) {
    echo "Perulangan ke: " . $i . '<br />';
}

echo "Perulangan 1 sampai 10 <br />";
for ($i=1; $i<=10; $i++) {
    echo "Perulangan ke: " . $i . '<br />';
}

echo "Perulangan Menurun dari 10 ke 1 <br />";

for ($i=10; $i>=1; $i--) {
    echo "Perulangan ke: " . $i . '<br />';
}


echo "Perulangan 1 sampai 10 <br />";
$i=1;
do {
    echo "Perulangan ke: " . $i . '<br />';
    $i++;
} while ($i<=10);
?>
</body>
</html>