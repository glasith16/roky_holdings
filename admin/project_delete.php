<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin(); verify_csrf();
$id=(int)($_POST['id']??0); $stmt=$pdo->prepare("SELECT image FROM projects WHERE id=?"); $stmt->execute([$id]); $p=$stmt->fetch();
if($p){$del=$pdo->prepare("DELETE FROM projects WHERE id=?");$del->execute([$id]);if($p['image'] && str_starts_with($p['image'],'uploads/')){ $path=__DIR__.'/../'.$p['image']; if(is_file($path)) unlink($path); }}
header('Location: dashboard.php'); exit;
