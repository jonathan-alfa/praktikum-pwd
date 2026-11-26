<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Form Method POST di php</title>
</head>
<body>
    <form method="post">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Mata Kuliah</td>
                <td>:</td>
                <td>
                    <select name="mk">
                        <option value="">---- Pilih Mata Kuliah ----</option>
                        <option value="Pemrograman Terstruktur">Pemrograman Terstruktur</option>
                        <option value="Pemrograman Web">Pemrograman Web</option>
                        <option value="Pemrograman Berorientasi Obyek">Pemrograman Berorientasi Obyek</option>
                        <option value="Algoritma & Struktur Data">Algoritma & Struktur Data</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <input type="radio" name="jk" value="Laki-laki">Laki-Laki<br>
                    <input type="radio" name="jk" value="Perempuan">Perempuan<br>
                </td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr align="center">
                <td colspan="3"><input type="submit" value="Simpan" name="submit">&nbsp; <input type="reset" value="Reset" name="Reset"></td>
            </tr>
        </table>
    </form>

    <?php 
        if(isset($_POST['submit'])) { //pengecekan jika diproses tombol submit, maka bernilai true
            $nama = $_POST['nama']; //variabel untuk mengambil nilai dari textfield nama
            $mk = $_POST['mk']; //variabel untuk mengambil nilai dari textfield nama
            $jk = $_POST['jk']; //variabel untuk mengambil nilai dari textfield jenis kelamin
            $email = $_POST['email']; //variabel untuk mengambil nilai dari textfield email

            echo "INI OUTPUT SESUAI INPUTAN DARI FORM DIATAS <br/>";
            echo "Nama : ". $nama;
            echo "<br/>Mata Kuliah : ". $mk;
            echo "<br/>Jenis Kelamin : ". $jk;
            echo "<br/>Email : ". $email;
        }
    ?>
</body>
</html>