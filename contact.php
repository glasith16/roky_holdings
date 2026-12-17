<?php
require_once 'config/database.php';
$pageTitle='Contact Us | ROKY Holdings';
$success=false; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  require_once 'includes/functions.php'; verify_csrf();
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $subject=trim($_POST['subject']??''); $message=trim($_POST['message']??'');
  if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $message==='') $error='Please enter your name, a valid email address and your message.';
  else {
    $stmt=$pdo->prepare("INSERT INTO inquiries (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$email,$phone,$subject,$message]); $success=true;
  }
}
require 'includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow eyebrow-light">CONTACT ROKY</span><h1>Let's talk about<br><em>your next project.</em></h1><p>Share your requirements with our team. We would be glad to hear from you.</p></div></section>
<section class="section contact-section"><div class="container contact-grid"><div><span class="eyebrow">GET IN TOUCH</span><h2>Start a <em>conversation.</em></h2><p class="lead">For project enquiries, consultancy or troubleshooting support, send us a message.</p><div class="contact-info"><div><span>Email</span><a href="mailto:info@rokyholdings.com">info@rokyholdings.com</a></div><div><span>Sales Hotline</span><a href="tel:+94705345345">+94 705 345 345</a></div><div><span>Service Hotline</span><a href="tel:+94701816161">+94 701 81 61 61</a></div><div><span>Main Hotline</span><a href="tel:+94112878757">+94 112 87 87 57</a></div><div><span>Location</span><p>No. 10, Raja Mawatha, Pita Kotte, Sri Lanka.</p></div></div></div>
<form class="contact-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<?php if($success): ?><div class="alert success">Thank you. Your enquiry has been submitted successfully.</div><?php elseif($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<div class="form-row"><label>Your name<input name="name" required maxlength="120" placeholder="Full name"></label><label>Email address<input type="email" name="email" required maxlength="190" placeholder="name@example.com"></label></div>
<div class="form-row"><label>Phone number <span>(optional)</span><input name="phone" maxlength="40" placeholder="+94"></label><label>Subject <span>(optional)</span><input name="subject" maxlength="180" placeholder="How can we help?"></label></div>
<label>Your message<textarea name="message" rows="5" required maxlength="5000" placeholder="Tell us a little about your project..."></textarea></label>
<button class="btn btn-dark" type="submit">Send enquiry <span>↗</span></button></form></div></section>
<?php require 'includes/footer.php'; ?>
