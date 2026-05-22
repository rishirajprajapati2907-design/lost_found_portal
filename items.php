<?php require('inc/db_config.php');
require('inc/essentials.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL - ITEMS</title>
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
        <h4 class="mb-3">ITEMS</h4>
        <div class="card mb-3">
            <div class="card-body">
                
                <div class="text-end mb-4">
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#item-modal">
                        <i class="bi bi-plus-square"></i> Add
                    </button>
                </div>
                <div class="modal fade" id="item-modal" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <form id="item_form" autocomplete="off">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Add item</h1>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Item Name</label>
                                            <input type="text" name="name" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Item Image</label>
                                            <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Item Description</label>
                                            <textarea name="desc" class="form-control" required rows="3"></textarea>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Item Status</label>
                                            <select class="form-select" name="status" aria-label="Default select example">
                                                <option value="0" selected>Lost</option>
                                                <option value="1">Found</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-bold">Features</label>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <?php 
                                                $res = selectAll('features');
                                                while($opt = mysqli_fetch_assoc($res)){
                                                    echo "
                                                    <label>
                                                    <input type = 'checkbox' name='features' class='form-check-input' value='$opt[id]'>
                                                        $opt[name]
                                                    </label>
                                                    ";
                                                }
                                            ?>
                                        </div>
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


                <div class="table-responsive-lg" style="height:450px; overflow-y:scroll;">
                    <table class="table table-hover border">
                        <thead class="table-dark text-light text-center">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Image</th>
                                <th scope="col">Description</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="item-data" class="text-center">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php');?>

    <script src="scripts/items.js"></script>
</body>
</html>