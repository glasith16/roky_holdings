<?php
require_once '../config/database.php'; require_once '../includes/functions.php'; require_admin(); verify_csrf();
$title=trim($_POST['title']??''); $category=trim($_POST['category']??''); $location=trim($_POST['location']??''); $status=$_POST['status']??'Ongoing'; $description=trim($_POST['description']??'');
if ($title==='' || $category==='') { header('Location: dashboard.php'); exit; }
$image='';
if (!empty($_FILES['image']['name']) && $_FILES['image']['error']===UPLOAD_ERR_OK) {
  if ($_FILES['image']['size'] > 5*1024*1024) exit('Image must be smaller than 5MB.');
  $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($_FILES['image']['tmp_name']);
  $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
  if (!isset($allowed[$mime])) exit('Only JPG, PNG and WEBP images are allowed.');
  $name=bin2hex(random_bytes(16)).'.'.$allowed[$mime]; $target=__DIR__.'/../uploads/'.$name;
  if (!move_uploaded_file($_FILES['image']['tmp_name'],$target)) exit('Image upload failed.');
  $image='uploads/'.$name;
}
$stmt=$pdo->prepare("INSERT INTO projects (title,category,location,status,description,image) VALUES (?,?,?,?,?,?)");
$stmt->execute([$title,$category,$location,$status,$description,$image]);
header('Location: dashboard.php'); exit;
