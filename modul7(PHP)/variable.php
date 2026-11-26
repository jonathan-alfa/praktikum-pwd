<!-- penulisan variabel tidak memerlukan pendeklarasikan tipe data -->
<?php  
$a = 17; // nilai variabel a berisi angka a(integer)
$a = "aku"; // nilai variabel a diubah menjadi kata (string)
$a = 17.42 // nilai variabel a diubah menjadi desimal
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan variabel pada PHP</title>
</head>
<body>
    <?php 
        $bilanganbulat = 17; // variabel berisi angka
        $teks = "jonathan"; // variabel berisi string
        $bilangandesimal = 12.2;

        echo "Nilai variabel bilangan bulat : ". $bilanganbulat . "<br/>";
        echo "Nilai variabel teks : ". $teks . "<br/>";
        echo "Nilai variabel bilangan desimal : ". $bilangandesimal . "<br/>";
    ?>
</body>
</html>
<!-- untuk menambahkan varibel harus memakai (.) -->