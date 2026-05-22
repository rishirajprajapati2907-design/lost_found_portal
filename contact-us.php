<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once('inc/scripts.php');
require_once('admin/inc/db_config.php');
require_once('admin/inc/essentials.php');

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])){
    $frm_data = filter($_POST);
    $q = "INSERT INTO `contact_us` (`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";
    $values = [$frm_data['name'],$frm_data['email'],$frm_data['subject'],$frm_data['message']];
    $sent = insert($q,$values,'ssss');

    if($sent == 1){
        $_SESSION['custom_alert'] = ['success','Mail sent Successfully'];
    } else {
        $_SESSION['custom_alert'] = ['error','Mail not sent, server down'];
    }

    header('Location: contact-us.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <?php require('inc/links.php');?>
    <title><?php echo $settings_r['portal_title']?>  - CONTACT US</title>
</head>
<body>
    <?php require('inc/header.php');?>
    <?php
    if(isset($_SESSION['custom_alert'])){
        custom_alert($_SESSION['custom_alert'][0], $_SESSION['custom_alert'][1]);
        unset($_SESSION['custom_alert']);
    }
    ?>
    <!-- Contact Us -->
    <h2 class="h-font text-center mt-lg-3 mt-2">CONTACT US</h2>
    <div class="h-line bg-dark"></div>
    <div class="container mt-3 mb-3">
        <div class="row g-2">
            <div class="col-lg-6">
                <div class="container-sm shadow rounded bg-white p-2">
                    <div class="text-center">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d235526.94958779323!2d75.69903519023427!3d22.7242049977344!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3962fcad1b410ddb%3A0x96ec4da356240f4!2sIndore%2C%20Madhya%20Pradesh!5e0!3m2!1sen!2sin!4v1778573723505!5m2!1sen!2sin" width="440" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded"></iframe>                 
                    </div>
                    <div>
                        <i class="bi bi-geo-alt-fill"></i>
                        <a href="https://maps.app.goo.gl/9cHD3JYipsszRUZo9" class="text-dark text-decoration-none">
                            https://maps.app.goo.gl/9cHD3JYipsszRUZo9
                        </a>
                    </div>
                    <div>
                        <h6>Contacts</h6>
                        <i class="bi bi-telephone-fill"></i>
                        <a href="tel: +919826585461" class="text-dark text-decoration-none">
                            +918827999571
                        </a>
                    </div>
                    <div>
                        <h6>Mail Us</h6>
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto: +919826585461" class="text-dark text-decoration-none">
                            askhelp@gmail.com
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="container shadow rounded bg-white p-2">
                    <h5 class="m-0 py-3 px-2">SEND MESSAGE</h5>
                    <form method="post" id="contact-us-form">
                        <div class="mb-3 p-auto">
                            <label for="name" class="form-label fw-bold">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email">
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-bold">Subject</label>
                            <input type="text" name="subject" id="subject" class="form-control" placeholder="Enter Subject">
                        </div>
                        <div class="mb-3">
                            <label for="msg" class="form-label fw-bold">Message</label>
                            <textarea class="form-control" name="message" placeholder="Type your message here" id="msg" style="resize:none;"></textarea>
                        </div>
                        <div>
                            <button type="submit" name="send" class="btn custom-bg text-white">SEND</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php 
        $contact_q = "SELECT * FROM `settings` WHERE `sr_no`=?";
        $values = [1];
        $contact_r = mysqli_fetch_assoc(select($contact_q,$values,'i'));
        $settings_q = "SELECT * FROM `contact_details` WHERE `sr_no`=?";
        $values = [1];
        $settings_r = mysqli_fetch_assoc(select($settings_q,$values,'i'));

    ?>
   <?php require('inc/footer.php');?>
</body>
</html>