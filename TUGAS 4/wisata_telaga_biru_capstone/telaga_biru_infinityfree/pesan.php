<?php
require_once "koneksi.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_pemesan"] ?? "");
    $identitas = trim($_POST["nomor_identitas"] ?? "");
    $hp = trim($_POST["nomor_hp"] ?? "");
    $hari = filter_var($_POST["waktu_perjalanan"] ?? null, FILTER_VALIDATE_INT);
    $peserta = filter_var($_POST["jumlah_peserta"] ?? null, FILTER_VALIDATE_INT);
    $penginapan = isset($_POST["penginapan"]) ? 1 : 0;
    $transportasi = isset($_POST["transportasi"]) ? 1 : 0;
    $makanan = isset($_POST["makanan"]) ? 1 : 0;

    if ($nama === "" || $identitas === "" || $hp === "" || !$hari || !$peserta || $hari < 1 || $peserta < 1) {
        $error = "Mohon lengkapi semua data. Hari dan jumlah peserta minimal 1.";
    } elseif (!$penginapan && !$transportasi && !$makanan) {
        $error = "Pilih minimal satu pelayanan paket perjalanan.";
    } else {
        $harga = ($penginapan * 1000000) + ($transportasi * 1200000) + ($makanan * 500000);
        $tagihan = $hari * $peserta * $harga;
        $stmt = $pdo->prepare("INSERT INTO pemesanan
        (nama_pemesan, nomor_identitas, nomor_hp, waktu_perjalanan, jumlah_peserta, penginapan, transportasi, makanan, harga_paket, jumlah_tagihan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama,$identitas,$hp,$hari,$peserta,$penginapan,$transportasi,$makanan,$harga,$tagihan]);
        header("Location: daftar.php?status=sukses"); exit;
    }
}
function rupiah($n){return "Rp ".number_format((float)$n,0,",",".");}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Form Pemesanan</title>
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}body{background:#eef7fb;padding:22px;color:#24343b}.box{max-width:680px;margin:20px auto;background:white;padding:28px;border-radius:13px;box-shadow:0 4px 16px #0002}
h2{color:#087eae;text-align:center}label{display:block;font-weight:bold;margin:14px 0 6px}input[type=text],input[type=number]{width:100%;padding:11px;border:1px solid #b8c6cc;border-radius:7px}
.option label{display:inline-block;font-weight:normal;margin:7px 14px 7px 0}.btn{display:inline-block;background:#087eae;color:white;padding:11px 17px;border:0;border-radius:7px;text-decoration:none;cursor:pointer;margin-top:18px}
.error{background:#ffe7e7;color:#9b1717;padding:11px;border-radius:7px}.small{color:#53656d;font-size:14px;line-height:1.6}
</style></head><body><div class="box">
<h2>Form Pemesanan Paket Wisata</h2><p class="small">Isi data pemesan dan pilih layanan perjalanan.</p>
<?php if($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<label>Nama Pemesan</label><input type="text" name="nama_pemesan" maxlength="100" required value="<?= htmlspecialchars($_POST["nama_pemesan"] ?? "") ?>">
<label>Nomor Identitas</label><input type="text" name="nomor_identitas" maxlength="30" required value="<?= htmlspecialchars($_POST["nomor_identitas"] ?? "") ?>">
<label>Nomor HP</label><input type="text" name="nomor_hp" maxlength="20" required value="<?= htmlspecialchars($_POST["nomor_hp"] ?? "") ?>">
<label>Waktu Perjalanan (hari)</label><input type="number" name="waktu_perjalanan" min="1" required value="<?= htmlspecialchars($_POST["waktu_perjalanan"] ?? "1") ?>">
<label>Jumlah Peserta</label><input type="number" name="jumlah_peserta" min="1" required value="<?= htmlspecialchars($_POST["jumlah_peserta"] ?? "1") ?>">
<label>Pelayanan Paket Perjalanan</label><div class="option">
<label><input type="checkbox" name="penginapan" <?= isset($_POST["penginapan"])?"checked":"" ?>> Penginapan (Rp1.000.000)</label>
<label><input type="checkbox" name="transportasi" <?= isset($_POST["transportasi"])?"checked":"" ?>> Transportasi (Rp1.200.000)</label>
<label><input type="checkbox" name="makanan" <?= isset($_POST["makanan"])?"checked":"" ?>> Makanan (Rp500.000)</label>
</div><p class="small">Total tagihan = hari × peserta × total harga layanan terpilih.</p>
<button class="btn" type="submit">Simpan Pemesanan</button> <a class="btn" href="index.php">Kembali</a>
</form></div></body></html>