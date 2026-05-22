<?php require('inc/db_config.php');
require('inc/essentials.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL - FEATURES & FACILITIES</title>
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
            #main-content{
                margin-top: 80px;
            }
            
            #admin-panel{
                width: 100%;
                height:auto;
                z-index: 1050;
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
        <h4 class="mb-3">FEATURES & FACILITIES</h4>
        <div class="card mb-3">
            <div class="card-body">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title m-0">FEATURES</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#feature-modal">
                        <i class="bi bi-plus-square"></i> Add
                    </button>
                </div>
                <div class="modal fade" id="feature-modal" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="feature-form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Add feature</h1>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="feature_name_inp" class="form-label">feature Name</label>
                                        <input type="text" name="feature_name" id="feature_name_inp" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="reset" class="btn text-secondary border-0 shadow-none" data-bs-dismiss="modal">CANCEL</button>
                                    <button type="submit" class="btn custom-bg text-white">SUBMIT</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="table-responsive-md" style="height:250px; overflow-y:scroll;">
                    <table class="table table-hover border">
                        <thead class="table-dark text-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="features-data">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title m-0">FACILITIES</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#facilities-modal">
                        <i class="bi bi-plus-square"></i> Add
                    </button>
                </div>
                <div class="modal fade" id="facilities-modal" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="facilities_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Add facility</h1>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">facility Name</label>
                                        <input type="text" name="facility_name" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">facility Icon</label>
                                        <input type="file" accept='.svg' name="facility_icon" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">facility description</label>
                                        <textarea name="desc" class="form-control" required rows="4"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="reset" class="btn text-secondary border-0 shadow-none" data-bs-dismiss="modal">CANCEL</button>
                                    <button type="submit" class="btn custom-bg text-white">SUBMIT</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="table-responsive-md" style="height:250px; overflow-y:scroll;">
                    <table class="table table-hover border">
                        <thead class="table-dark text-light sticky-top">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Icon</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="facilities-data">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php');?>
    <script src="scripts/facilities_features.js"></script>
</body>
</html>