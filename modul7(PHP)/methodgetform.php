<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerapan Method Get di PHP</title>
</head>
<body>
    <form method="get">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td><input type="text" name="nim"></td>
            </tr>
            <tr align="center">
                <td colspan="3"><input type="submit" value="Simpan" name="submit">&nbsp; <input type="reset" value="Reset" name="Reset"></td>
            </tr>
        </table>
    </form>

    <?php 
        if(isset($_GET['submit'])) { //pengecekan jika diproses tombol submit, maka bernilai true
            $nama = $_GET['nama']; //variabel untuk mengambil nilai dari URL nama
            $nim = $_GET['nim']; //variabel untuk mengambil nilai dari URL nim

            echo "INI OUTPUT SESUAI INPUTAN DARI FORM DIATAS <br/>";
            echo "Nama : ". $nama;
            echo "<br/>NIM : ". $nim;
        }
    ?>
</body>
</html>