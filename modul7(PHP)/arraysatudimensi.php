<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan array satu dimensi</title>
</head>
<body>
    <?php 
        #cara pertama mendeklarasikan array 1 dimensi
        print ("CARA PERTAMA MENDEKLARASIKAN ARRAY 1 DIMENSI: <br/>");
        $kota[0] = "Yogyakarta";
        $kota[1] = "Jakarta";
        $kota[2] = "Malang";
        print ("Kota pilihanmu: $kota[2]"); //print cara lain dari echo

        echo "<br/><br/><br/>";

        #cara kedua mendeklarasikan array 1 dimensi
        print ("CARA KEDUA MENDEKLARASIKAN ARRAY 1 DIMENSI: <br/>");
        $kota2 = array(0=>"Jember", 1=>"Bondowoso", 2=>"Surabaya");
        print ("Kota Pilihanmu : $kota2[0]");

        echo "<br/><br/><br/>";

        #cara ketiga mendeklarasikan array dengan nilai index berupa teks, bukan angka
        print ("CARA KETIGA MENDEKLARASIKAN ARRAY 1 DIMENSI: <br/>");
        $inisialkota = array("JBR"=>"Jember", "BDW"=>"Bondowoso", "SBY"=>"Surabaya");
        echo "Inisial JBR adalah kota : ".  $inisialkota["JBR"]."";
    ?>
</body>
</html>