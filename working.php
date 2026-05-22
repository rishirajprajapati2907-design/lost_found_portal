<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <?php require('inc/links.php');?>
    <title><?php echo $settings_r['portal_title']?>  - HOW IT WORKS</title>
</head>
<body>
    <?php require('inc/header.php');?>
    <?php 
        $contact_q = "SELECT * FROM `settings` WHERE `sr_no`=?";
        $values = [1];
        $contact_r = mysqli_fetch_assoc(select($contact_q,$values,'i'));
        $settings_q = "SELECT * FROM `contact_details` WHERE `sr_no`=?";
        $values = [1];
        $settings_r = mysqli_fetch_assoc(select($settings_q,$values,'i'));
    ?>
    <!-- How it Works -->
    <h3 class="text-center h-font mt-lg-4 mt-3">HOW IT WORKS</h3>
    <div class="h-line bg-dark"></div>
    <br>
    <div class="container mb-lg-3 mb-2">
        <div class="row justify-content-around g-2">
            <div class="col-lg-3 d-flex justify-content-center align-items-center">
                <div class="card shadow-md me-3 border-0 bg-light border-top border-3 border-dark custom-border" style="width: 250px;">
                    <div class="card-body">
                        <h5 class="card-title">Step 1</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">
                            Sign Up / Login
                        </h6>
                        <p class="card-text">
                            Student registers with name, roll number & email
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-center align-items-center">
                <div class="card shadow-md me-3 border-0 bg-light border-top border-3 border-dark custom-border" style="width: 250px;">
                    <div class="card-body">
                        <h5 class="card-title">Step 2</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">Post Your Item</h6>
                        <p class="card-text">
                            Lost something? Fill the form with item details + photo
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-center align-items-center">
                <div class="card shadow-md me-3 border-top border-3 border-dark custom-border border-0 bg-light" style="width: 250px;">
                    <div class="card-body">
                        <h5 class="card-title">Step 3</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">System Searches</h6>
                        <p class="card-text">
                            Portal checks if anyone posted your item as 'Found'
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-center align-items-center">
                <div class="card shadow-md border-top border-3 border-dark custom-border me-3 border-0 bg-light" style="width: 250px;">
                    <div class="card-body">
                        <h5 class="card-title">Step 4</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">Match Found!</h6>
                        <p class="card-text">
                            If match exists, both students get notiﬁed instantly
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-center align-items-center">
                <div class="card border-top border-3 border-dark custom-border shadow-md me-3 border-0 bg-light" style="width: 250px;">
                    <div class="card-body">
                        <h5 class="card-title">Step 5</h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">Item Returned</h6>
                        <p class="card-text">
                            Students connect and the item is returned safely!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <?php require('inc/footer.php');?>
</body>
</html>