<?php require('inc/db_config.php');
require('inc/essentials.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL - CAROUSEL</title>
    <?php require('inc/links.php');?>
    <style>
        #admin-panel{
            height: 100%;
            position: fixed;
        }
        .custom-bg{
            background-color: #20c997;
        }
        .custom-bg:hover{
            background-color: #20c999;
        }
        .custom-bg:active{
            background-color: #20c999 !important;
        }
        @media screen and (max-width: 991px) {   
            #admin-panel {
                position: relative;
                width: 100%;
                height: auto;
                z-index: 1050;
            }

            #main-content{
                margin-top: 80px;
            }
        }
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }

        /* Firefox */
        input[type=number] {
        -moz-appearance: textfield;
        }
    </style>
</head>
<body>
    <?php require('inc/header.php');?>
    <div class="col-lg-10 ms-auto p-4" id="main-content">
        <h4 class="mb-3">CAROUSEL</h4>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title m-0">Carousel Images</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#carousel-modal">
                        <i class="bi bi-plus-square"></i> Add
                    </button>
                </div>
                <div class="modal fade" id="carousel-modal" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="carousel-form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Image</h1>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="carousel_picture_inp" class="form-label">Member Picture</label>
                                        <input type="file" name="carousel_picture" id="carousel_picture_inp" accept=".jpg,.webp,.jpeg,.png,$_FILES[0]" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn text-secondary border-0 shadow-none" onclick="carousel_picture_inp.value=''" data-bs-dismiss="modal">CANCEL</button>
                                    <button type="button" class="btn custom-bg text-white" onclick="add_image()">SUBMIT</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row" id="carousel-data">
                </div>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php');?>
    <script src="scripts/carousel.js"></script>
</body>
</html>