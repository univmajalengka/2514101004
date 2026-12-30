<?php
require_once "koneksi.php";
$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
$q = $pdo->prepare("SELECT * FROM pemesanan WHERE id=?"); $q->execute([$id]); $d=$q->fetch();
if(!$d){http_response_code(404);exit("Data pesanan tidak ditemukan.");}
$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $nama=trim($_POST["nama_pemesan"]??"");$identitas=trim($_POST["nomor_identitas"]??"");$hp=trim($_POST["nomor_hp"]??"");
    $hari=(int)($_POST["waktu_perjalanan"]??0);$peserta=(int)($_POST["jumlah_peserta"]??0);
    $penginapan=isset($_POST["penginapan"])?1:0;$transportasi=isset($_POST["transportasi"])?1:0;$makanan=isset($_POST["makanan"])?1:0;
    if($nama===""||$identitas===""||$hp===""||$hari<1||$peserta<1)$error="Semua data wajib diisi. Hari dan peserta minimal 1.";
    elseif(!$penginapan&&!$transportasi&&!$makanan)$error="Pilih minimal satu pelayanan.";
    else{
        $harga=$penginapan*1000000+$transportasi*1200000+$makanan*500000;$tagihan=$hari*$peserta*$harga;
        $u=$pdo->prepare("UPDATE pemesanan SET nama_pemesan=?,nomor_identitas=?,nomor_hp=?,waktu_perjalanan=?,jumlah_peserta=?,penginapan=?,transportasi=?,makanan=?,harga_paket=?,jumlah_tagihan=? WHERE id=?");
        $u->execute([$nama,$identitas,$hp,$hari,$peserta,$penginapan,$transportasi,$makanan,$harga,$tagihan,$id]);
        header("Location: daftar.php?status=diubah");exit;
    }
    $d=array_merge($d,["nama_pemesan"=>$nama,"nomor_identitas"=>$identitas,"nomor_hp"=>$hp,"waktu_perjalanan"=>$hari,"jumlah_peserta"=>$peserta,"penginapan"=>$penginapan,"transportasi"=>$transportasi,"makanan"=>$makanan]);
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Pesanan</title>
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}body{background:#eef7fb;padding:20px}.box{max-width:650px;margin:auto;background:white;padding:25px;border-radius:12px}
h2{color:#087eae}label{display:block;font-weight:bold;margin:13px 0 6px}input[type=text],input[type=number]{width:100%;padding:10px;border:1px solid #bbc8ce;border-radius:6px}
.opt label{display:inline-block;font-weight:normal;margin-right:12px}.btn{display:inline-block;background:#087eae;color:white;padding:10px 15px;border:0;border-radius:6px;text-decoration:none;cursor:pointer;margin-top:15px}.error{background:#fee;color:#900;padding:10px}
</style></head><body><div class="box"><h2>Edit Pemesanan</h2>
<?php if($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="id" value="<?= $id ?>">
<label>Nama Pemesan</label><input type="text" name="nama_pemesan" required value="<?= htmlspecialchars($d["nama_pemesan"]) ?>">
<label>Nomor Identitas</label><input type="text" name="nomor_identitas" required value="<?= htmlspecialchars($d["nomor_identitas"]) ?>">
<label>Nomor HP</label><input type="text" name="nomor_hp" required value="<?= htmlspecialchars($d["nomor_hp"]) ?>">
<label>Waktu Perjalanan (hari)</label><input type="number" min="1" name="waktu_perjalanan" required value="<?= (int)$d["waktu_perjalanan"] ?>">
<label>Jumlah Peserta</label><input type="number" min="1" name="jumlah_peserta" required value="<?= (int)$d["jumlah_peserta"] ?>">
<label>Pelayanan</label><div class="opt">
<label><input type="checkbox" name="penginapan" <?= $d["penginapan"]?"checked":"" ?>> Penginapan</label>
<label><input type="checkbox" name="transportasi" <?= $d["transportasi"]?"checked":"" ?>> Transportasi</label>
<label><input type="checkbox" name="makanan" <?= $d["makanan"]?"checked":"" ?>> Makanan</label>
</div><button class="btn" type="submit">Simpan Perubahan</button> <a class="btn" href="daftar.php">Batal</a>
</form></div></body></html>