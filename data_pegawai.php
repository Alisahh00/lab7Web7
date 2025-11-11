<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Pegawai Sederhana</title>
</head>
<body>

    <h2>Input Data Pegawai</h2>
    
    <form method="post" action="">
        <label for="nama">Nama Lengkap:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="tanggal_lahir">Tanggal Lahir:</label><br>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required><br><br>

        <label for="pekerjaan">Pilih Pekerjaan:</label><br>
        <select id="pekerjaan" name="pekerjaan" required>
            <option value="" disabled selected>-- Pilih Salah Satu --</option>
            <option value="Software Engineer">Software Engineer</option>
            <option value="Akuntan">Akuntan</option>
            <option value="Desainer Grafis">Desainer Grafis</option>
            <option value="Marketing Manager">Marketing Manager</option>
        </select><br><br>

        <button type="submit" name="submit">Tampilkan Data</button>
    </form>

    <hr>

    <?php
    // Cek apakah form sudah disubmit
    if (isset($_POST['submit'])) {
        // Ambil data dari form
        $nama = htmlspecialchars($_POST['nama']);
        $tanggal_lahir_str = $_POST['tanggal_lahir'];
        $pekerjaan = htmlspecialchars($_POST['pekerjaan']);

        // --- 1. Fungsi Perhitungan Umur ---
        function hitungUmur($tanggal_lahir_str) {
            $tgl_lahir = new DateTime($tanggal_lahir_str);
            $tgl_sekarang = new DateTime();
            // Menghitung selisih tahun (y)
            $umur = $tgl_sekarang->diff($tgl_lahir)->y; 
            return $umur;
        }

        // --- 2. Fungsi Penentuan Gaji ---
        function tentukanGaji($pekerjaan) {
            $gaji = 0; 

            switch ($pekerjaan) {
                case 'Software Engineer':
                    $gaji = 15000000;
                    break;
                case 'Akuntan':
                    $gaji = 8000000;
                    break;
                case 'Desainer Grafis':
                    $gaji = 6500000;
                    break;
                case 'Marketing Manager':
                    $gaji = 12000000;
                    break;
                default:
                    $gaji = 0; 
                    break;
            }
            // Format angka menjadi mata uang (tanpa desimal)
            return number_format($gaji, 0, ',', '.'); 
        }

        // Lakukan perhitungan dan penentuan
        $umur = hitungUmur($tanggal_lahir_str);
        $gaji_formatted = tentukanGaji($pekerjaan);
        // Format tanggal lahir menjadi lebih mudah dibaca
        $tanggal_lahir_formatted = date('d F Y', strtotime($tanggal_lahir_str)); 

        // Tampilkan Output
        echo "<h3>Hasil Data Pegawai</h3>";
        echo "<p><strong>Nama:</strong> " . $nama . "</p>";
        echo "<p><strong>Tanggal Lahir:</strong> " . $tanggal_lahir_formatted . "</p>";
        echo "<p><strong>Umur:</strong> " . $umur . " tahun</p>";
        echo "<p><strong>Pekerjaan:</strong> " . $pekerjaan . "</p>";
        echo "<p><strong>Gaji Pokok:</strong> Rp " . $gaji_formatted . "</p>";
    }
    ?>

</body>
</html>