<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('inc/links.php');?>
    <title><?php echo $settings_r['portal_title']?> - LOST ITEMS</title>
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
    <!-- Lost Items -->
    <h3 class="text-center h-font mt-lg-4 mt-3">LOST ITEMS</h3>
    <div class="h-line bg-dark"></div>
    <br>
    <div class="container-fluid mb-lg-3 mb-2">
        <div class="row justify-content-center g-3">
            <?php 
                $item_res = select("SELECT * FROM `items` WHERE `status`=?",[0],'i');

                while($item_data = mysqli_fetch_assoc($item_res))
                {
                    $item_img = !empty($item_data['image']) ? ITEMS_IMG_PATH.$item_data['image'] : 'images/1.jpg';
                    $item_name = htmlspecialchars($item_data['name']);
                    $item_description = htmlspecialchars($item_data['description']);

                    echo<<<data
                    <div class="col-lg-3 col-md-4 col-sm-6 d-flex justify-content-center">
                        <div class="card" style="max-width: 250px;">
                            <img src="$item_img" class="card-img-top" alt="$item_name">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">$item_name</h5>
                                <p class="card-text mb-3">$item_description</p>
                                <span class="badge rounded-pill text-bg-danger mt-auto">Lost</span>
                            </div>
                        </div>
                    </div>
                    data;
                }
            ?>
        </div>
    </div>
   <?php require('inc/footer.php');?>
    <script>
        var swiper = new Swiper(".mySwiper", {
        spaceBetween: 30,
        effect: "fade",
        loop: true,
        autoplay: true,
        });
        var swiper = new Swiper(".testimonialsSwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "3",
            coverflowEffect: {
                rotate: 50,
                stretch: 0,
                loop: true,
                depth: 100,
                modifier: 1,
                slideShadows: false,
            },
        });
    </script>
</body>
</html>