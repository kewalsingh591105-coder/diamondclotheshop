<?php
require_once 'config.php'; $pageTitle='Customer Enquiry'; $success=false; $error='';
$name=$email=$phone=$message=''; $product=trim($_GET['product'] ?? '');
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $message=trim($_POST['message'] ?? ''); $product=trim($_POST['product'] ?? '');
  if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $message==='') $error='Please enter your name, a valid email address and a message.';
  elseif (!$pdo) $error='The enquiry service is not connected yet. Please import the database setup and try again.';
  else {
    try { $stmt=$pdo->prepare('INSERT INTO enquiries (name,email,phone,product,message) VALUES (?,?,?,?,?)'); $stmt->execute([$name,$email,$phone,$product,$message]); $success=true; $name=$email=$phone=$message=$product=''; }
    catch(PDOException $e) { $error='We could not submit your enquiry. Please try again in a moment.'; }
  }
}
require 'includes/header.php';
?>
<section class="page-hero enquiry-hero"><div class="container"><span class="eyebrow light-eyebrow">WE'D LOVE TO HEAR FROM YOU</span><h1>Let's start a<br><em>conversation.</em></h1><p>Need help finding a style or want to know more about a product? Send us a message.</p></div></section>
<section class="section container enquiry-layout"><div class="enquiry-intro"><span class="eyebrow">PERSONAL SERVICE, ALWAYS</span><h2>Your next great<br><em>find is closer.</em></h2><p>Share a few details and our team will get back to you. Whether it is a product question, availability or a general enquiry, we are happy to help.</p><div class="contact-detail"><span>EMAIL</span><a href="mailto:hello@diamondclothsshop.com">hello@diamondclothsshop.com</a></div><div class="contact-detail"><span>LOCATION</span><p>India</p></div></div>
<div class="form-panel">
<?php if($success): ?><div class="success-message"><strong>Thank you for reaching out.</strong><p>Your enquiry has been submitted successfully. Our team will be in touch.</p></div><?php endif; ?>
<?php if($error): ?><div class="error-message"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="enquiry.php" class="enquiry-form">
<label>Your name<input type="text" name="name" value="<?= e($name) ?>" placeholder="Enter your full name" required></label>
<label>Email address<input type="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com" required></label>
<label>Phone number <span class="muted">(optional)</span><input type="tel" name="phone" value="<?= e($phone) ?>" placeholder="+91"></label>
<label>Product of interest <span class="muted">(optional)</span><input type="text" name="product" value="<?= e($product) ?>" placeholder="What are you looking for?"></label>
<label>Your message<textarea name="message" rows="5" placeholder="Tell us how we can help..." required><?= e($message) ?></textarea></label>
<button class="btn btn-green" type="submit">Submit enquiry <span>↗</span></button><small class="form-note">Your details will only be used to respond to your enquiry.</small>
</form></div></section>
<?php require 'includes/footer.php'; ?>
