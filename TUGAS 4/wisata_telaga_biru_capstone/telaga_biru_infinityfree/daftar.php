<?php
require_once "koneksi.php";
$data = $pdo->query("SELECT * FROM pemesanan ORDER BY id DESC")->fetchAll();
function rupiah($n){return "Rp ".number_format((float)$n,0,",",".");}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar Pesanan</title>
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}body{background:#eef7fb;padding:20px}.box{max-width:1200px;margin:auto;background:white;padding:24px;border-radius:12px;overflow-x:auto}
h2{color:#087eae}.btn{display:inline-block;background:#087eae;color:white;padding:8px 12px;text-decoration:none;border:0;border-radius:6px;cursor:pointer}
.delete{background:#bd3434}table{width:100%;border-collapse:collapse;margin-top:18px;min-width:900px}th,td{border:1px solid #d7e0e4;padding:9px;text-align:left}th{background:#087eae;color:white}.ok{background:#e3f8e9;color:#176b35;padding:10px}
</style></head><body><div class="box"><h2>Daftar Pemesanan Paket Wisata</h2>
<?php if(($_GET["status"]??"")==="sukses"): ?><p class="ok">Pemesanan berhasil disimpan.</p><?php elseif(($_GET["status"]??"")==="diubah"): ?><p class="ok">Pesanan berhasil diperbarui.</p><?php endif; ?>
<p><a class="btn" href="pesan.php">+ Tambah Pesanan</a> <a class="btn" href="index.php">Beranda</a></p>
<table><tr><th>No</th><th>Nama</th><th>Identitas</th><th>HP</th><th>Hari</th><th>Peserta</th><th>Layanan</th><th>Harga Paket</th><th>Tagihan</th><th>Aksi</th></tr>
<?php if(!$data): ?><tr><td colspan="10">Belum ada data pemesanan.</td></tr><?php endif; ?>
<?php foreach($data as $i=>$d): ?>
<tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($d["nama_pemesan"]) ?></td><td><?= htmlspecialchars($d["nomor_identitas"]) ?></td><td><?= htmlspecialchars($d["nomor_hp"]) ?></td>
<td><?= (int)$d["waktu_perjalanan"] ?></td><td><?= (int)$d["jumlah_peserta"] ?></td>
<td><?= htmlspecialchars(implode(", ",array_filter([$d["penginapan"]?"Penginapan":"",$d["transportasi"]?"Transportasi":"",$d["makanan"]?"Makanan":""]))) ?></td>
<td><?= rupiah($d["harga_paket"]) ?></td><td><?= rupiah($d["jumlah_tagihan"]) ?></td>
<td><a class="btn" href="edit.php?id=<?= (int)$d["id"] ?>">Edit</a>
<form method="post" action="hapus.php" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')"><input type="hidden" name="id" value="<?= (int)$d["id"] ?>"><button class="btn delete" type="submit">Hapus</button></form></td></tr>
<?php endforeach; ?></table></div></body></html>