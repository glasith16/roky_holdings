<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin(); verify_csrf();
$id=(int)($_POST['id']??0); $stmt=$pdo->prepare("SELECT * FROM projects WHERE id=?"); $stmt->execute([$id]); $old=$stmt->fetch(); if(!$old) exit('Project not found.');
$title=trim($_POST['title']??''); $category=trim($_POST['category']??''); $location=trim($_POST['location']??''); $status=$_POST['status']??'Ongoing'; $description=trim($_POST['description']??'');
if($title===''||$category==='') exit('Title and category are required.');
$image=$old['image'];
if(!empty($_FILES['image']['name']) && $_FILES['image']['error']===UPLOAD_ERR_OK){
 if($_FILES['image']['size']>5*1024*1024) exit('Image must be smaller than 5MB.');
 $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['image']['tmp_name']);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];if(!isset($allowed[$mime]))exit('Only JPG, PNG and WEBP images are allowed.');
 $name=bin2hex(random_bytes(16)).'.'.$allowed[$mime];if(!move_uploaded_file($_FILES['image']['tmp_name'],__DIR__.'/../uploads/'.$name))exit('Upload failed.');$image='uploads/'.$name;
 if($old['image'] && str_starts_with($old['image'],'uploads/')){$oldPath=__DIR__.'/../'.$old['image'];if(is_file($oldPath))unlink($oldPath);}
}
$update=$pdo->prepare("UPDATE projects SET title=?,category=?,location=?,status=?,description=?,image=? WHERE id=?");$update->execute([$title,$category,$location,$status,$description,$image,$id]);header('Location: dashboard.php');exit;
