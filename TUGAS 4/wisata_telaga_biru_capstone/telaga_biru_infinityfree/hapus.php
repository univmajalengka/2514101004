<?php
require_once "koneksi.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id=(int)($_POST["id"]??0);
    if($id>0){$stmt=$pdo->prepare("DELETE FROM pemesanan WHERE id=?");$stmt->execute([$id]);}
}
header("Location: daftar.php");exit;
?>