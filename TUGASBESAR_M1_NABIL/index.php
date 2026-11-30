<?php
session_start();

if (isset($_POST['reset_data'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (!isset($_SESSION['data_dokter'])) {
    $_SESSION['data_dokter'] = [];
}

$nama = $spesialis = $ruangan = $kontak = $no_sip = "";
$namaErr = $spesialisErr = $ruanganErr = $kontakErr = $no_sipErr ="";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_dokter'])) {

    $nama = trim($_POST["nama"] ?? "");
    if (empty($nama)) {
        $namaErr = "Nama wajib diisi";
    }

    $spesialis = trim($_POST["spesialis"] ?? "");
    if (empty($spesialis)) {
        $spesialisErr = "Spesialis wajib diisi";
    }

    $ruangan = trim($_POST["ruangan"] ?? "");
    if (empty($ruangan)) {
        $ruanganErr = "Ruangan wajib diisi";
    }

    $kontak = trim($_POST["kontak"] ?? "");
    if (empty($kontak)) {
        $kontakErr = "Nomor telepon wajib diisi";
    } elseif (!ctype_digit($kontak)) {
        $kontakErr = "Nomor telepon hanya boleh angka";
    }

    $no_sip = trim($_POST["no_sip"] ?? "");
    if (empty($no_sip)) {
        $no_sipErr = "Nomor Surat Izin Praktik wajib diisi";
    } elseif (!ctype_digit($no_sip)) {
        $no_sipErr = "Nomor Surat Izin Praktik hanya boleh angka";
    }

    if (!$namaErr && !$no_sipErr && !$spesialisErr && !$ruanganErr && !$kontakErr) {
    $_SESSION['data_dokter'][] = [
        'nama' => $nama,
        'no_sip' => $no_sip,
        'spesialis' => $spesialis,
        'ruangan' => $ruangan,
        'kontak' => $kontak
    ];
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Dokter</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .btn-reset { background-color; #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 15px;}
        .btn-reset:hover { background-color: #c82333; }
        .header-tabel { display: flex; justify-content: space-between; align-items: center;}
    </style>
</head>

<body>
    <div class="container">
        <h2>Informasi Dokter</h2>
        <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">

            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="<?php echo $nama; ?>">
                <span class="error"><?php echo $namaErr ? "* $namaErr" : ""; ?></span>
            </div>

            <div class="form-group">
                <label for="no_sip">Nomor Surat Izin Praktik:</label>
                <input type="text" id="no_sip" name="no_sip" value="<?php echo $no_sip; ?>">
                <span class="error"><?php echo $no_sipErr ? "* $no_sipErr" : ""; ?></span>
            </div>

            <div class="form-group">
                <label for="spesialis">Spesialis:</label>
                <select id="spesialis" name="spesialis">
                    <option value="">-- Pilih Spesialis--</option>
                    <option value="Spesialis Gigi" <?php echo ($spesialis == "Spesialis Gigi") ? "selected" : ""; ?>>Spesialis Gigi</option>
                    <option value="Spesialis THT" <?php echo ($spesialis == "Spesialis THT") ? "selected" : ""; ?>>Spesialis THT</option>
                    <option value="Spesialis Kandungan" <?php echo ($spesialis == "Spesialis Kandungan") ? "selected" : ""; ?>>Spesialis Kandungan</option>
                    <option value="Spesialis Jantung" <?php echo ($spesialis == "Spesialis Jantung") ? "selected" : ""; ?>>Spesialis Jantung</option>
                </select>
                <span class="error"><?php echo $spesialisErr ? "* $spesialisErr" : ""; ?></span>
            </div>

             <div class="form-group">
                <label for="ruangan">Ruangan:</label>
                <input type="text" id="ruangan" name="ruangan" value="<?php echo $ruangan; ?>">
                <span class="error"><?php echo $ruanganErr ? "* $ruanganErr" : ""; ?></span>
            </div>

            <div class="form-group">
                <label for="kontak">Kontak:</label>
                <input type="text" id="kontak" name="kontak" value="<?php echo $kontak; ?>">
                <span class="error"><?php echo $kontakErr ? "* $kontakErr" : ""; ?></span>
            </div>

            <div class="button-container">
                <button type="submit" name="submit_dokter">Input Data Dokter</button>
            </div>
        </form>
    </div>

    <?php if (!empty($_SESSION['data_dokter'])) { ?>
    <div class="container">
        <div class="header-tabel">
            <h3>Informasi Dokter:</h3>
            <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>" style="margin:0;">
                <button type="submit" name="reset_data" class="btn-reset">Kosongkan Data Tabel</button>
            </form>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="15%">Nama</th>
                        <th width="20%">Nomor SIP</th>
                        <th width="15%">Spesialis</th>
                        <th width="15%">Ruangan</th>
                        <th width="20%">Kontak</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['data_dokter'] as $dokter) { ?>
                    <tr>
                        <td><?php echo $dokter['nama']; ?></td>
                        <td><?php echo $dokter['no_sip']; ?></td>
                        <td><?php echo $dokter['spesialis']; ?></td>
                        <td><?php echo $dokter['ruangan']; ?></td>
                        <td><?php echo $dokter['kontak']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } ?>
</body>

</html>