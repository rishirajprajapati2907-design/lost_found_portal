<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('inc/links.php');?>
    <title><?php echo $settings_r['portal_title']?> - HOME</title>
</head>
<body>
    <?php require('inc/header.php');?>
    <!-- Carousel -->
    <!-- <div class="swiper mySwiper mb-lg-3 mb-2 p-2">
        <div class="swiper-wrapper">
            <?php 
                $res = selectAll('carousel');
                while($row = mysqli_fetch_assoc($res)){
                        
                        $path = CAROUSEL_IMG_PATH;
                        echo <<< data
                            <div class="swiper-slide">
                                <img src="$path$row[image]" class="w-100"/>
                            </div>
                        data;
                    }
            ?>
        </div>
    </div>   -->
    <!-- Found Items -->
    <h3 class="text-center h-font mt-5">FOUND ITEMS</h3>
    <div class="h-line bg-dark"></div>
    <br>
    <div class="container mb-lg-3 mb-2">
        <div class="row justify-content-center g-3">
            <?php
                $found_res = select("SELECT * FROM `items` WHERE `status`=? ORDER BY `id` DESC LIMIT 3", [1], 'i');
                while($item_data = mysqli_fetch_assoc($found_res)){
                    $item_img = !empty($item_data['image']) ? ITEMS_IMG_PATH.$item_data['image'] : 'images/1.jpg';
                    $item_name = htmlspecialchars($item_data['name']);
                    $item_description = htmlspecialchars($item_data['description']);
                    echo <<<data
                    <div class="col-lg-4 col-md-6 col-sm-6 d-flex justify-content-center">
                        <div class="card h-100 w-100" style="max-width: 250px;">
                            <img src="$item_img" class="card-img-top" alt="$item_name">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">$item_name</h5>
                                <p class="card-text mb-3">$item_description</p>
                                <span class="badge rounded-pill text-bg-success mt-auto">Found</span>
                            </div>
                        </div>
                    </div>
                    data;
                }
            ?>
        </div>
    </div>
    <div class="text-center mb-3">
        <a href="found-items.php" class="btn shadow-none btn-outline-dark btn-sm">View More >>> </a>
    </div>
    <!-- Lost Items -->
    <h3 class="text-center h-font">LOST ITEMS</h3>
    <div class="h-line bg-dark"></div>
    <br>
    <div class="container mb-lg-3 mb-2">
        <div class="row justify-content-center g-3">
            <?php
                $lost_res = select("SELECT * FROM `items` WHERE `status`=? ORDER BY `id` DESC LIMIT 3", [0], 'i');
                while($item_data = mysqli_fetch_assoc($lost_res)){
                    $item_img = !empty($item_data['image']) ? ITEMS_IMG_PATH.$item_data['image'] : 'images/1.jpg';
                    $item_name = htmlspecialchars($item_data['name']);
                    $item_description = htmlspecialchars($item_data['description']);
                    echo <<<data
                    <div class="col-lg-4 col-md-6 col-sm-6 d-flex justify-content-center">
                        <div class="card h-100 w-100" style="max-width: 250px;">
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
    <div class="text-center mb-3">
        <a href="lost-items.php" class="btn shadow-none btn-outline-dark btn-sm">View More >>> </a>
    </div>
    <!-- About Us Section -->
    <h3 class="text-center h-font">ABOUT US</h3>
    <div class="h-line bg-dark"></div>
    <br>
    <div class="container mb-lg-3 mb-2">
        <div class="row justify-content-around g-2">
            <p>
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Asperiores autem obcaecati sapiente. Iste, dignissimos. Sed asperiores laudantium reprehenderit totam ipsa?
            </p>
        </div>
    </div>
    <div class="text-center mb-3">
        <a href="about-us.php" class="btn shadow-none btn-outline-dark btn-sm">View More >>> </a>
    </div>    
    <!-- How it Works -->
    <h3 class="text-center h-font">HOW IT WORKS</h3>
    <div class="h-line bg-dark"></div>
    <br>
    <div class="container mb-lg-3 mb-2">
        <div class="row justify-content-around g-2">
            <p>
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Asperiores autem obcaecati sapiente. Iste, dignissimos. Sed asperiores laudantium reprehenderit totam ipsa?
            </p>
        </div>
    </div>
    <div class="text-center mb-3">
        <a href="working.php" class="btn shadow-none btn-outline-dark btn-sm">View More >>> </a>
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