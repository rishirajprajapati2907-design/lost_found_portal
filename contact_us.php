<?php require('inc/db_config.php');
require('inc/essentials.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL - QUERIES</title>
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
                height:auto;
                width:100%;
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
        <h4 class="mb-3">QUERIES</h4>
        <?php 
            if(isset($_GET['del'])){

                $frm_data = filter($_GET);

                // DELETE ALL MAILS
                if($frm_data['del'] == 'all'){

                    $delete_q = "DELETE FROM `contact_us`";

                    if(mysqli_query($con, $delete_q)){
                        custom_alert('success','All mails deleted successfully');
                    }
                    else{
                        custom_alert('error','Failed to delete mails!');
                    }
                }

                // DELETE SINGLE MAIL
                else{

                    $sr_no = (int)$frm_data['del'];

                    $delete_q = "DELETE FROM `contact_us` WHERE `sr_no`=?";

                    $values = [$sr_no];

                    if(delete($delete_q, $values, 'i')){
                        custom_alert('success','Mail deleted successfully');
                    }
                    else{
                        custom_alert('error','Mail not deleted!');
                    }
                }
            }

            if(isset($_GET['seen'])){
                $frm_data = filter($_GET);

                    if($frm_data['seen']=="all"){
                        $q = "UPDATE `contact_us` SET `seen`=?";
                        $values = [1];

                        if(update($q,$values,'i')){
                            custom_alert('success','marked as read');
                            }else{
                            custom_alert('error','operation not performed');
                        }                    
                    }else{
                        $q = "UPDATE `contact_us` SET `seen`=? WHERE `sr_no`=?";
                        $values = [1,$frm_data['seen']];

                        if(update($q,$values,'ii')){
                            custom_alert('success','marked as read');
                            }else{
                            custom_alert('error','operation not performed');
                        }
                    }
            }
        ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="text-end mb-3">
                    <a href="?seen=all" class="btn btn-dark shadow-none btn-sm rounded-pill">
                        <i class="bi bi-check-all"></i> Mark all as read
                    </a>
                    <a href="?del=all" class="btn btn-danger shadow-none btn-sm rounded-pill">
                        <i class="bi bi-trash"></i> Delete all mails
                    </a>
                </div>
                <div class="table-responsive-md" style="height:450px; overflow-y:scroll;">
                    <table class="table table-hover border">
                        <thead class="table-dark text-light sticky-top">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Subject</th>
                                <th scope="col"width="20%">Message</th>
                                <th scope="col">Date</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                
                                // SELECT DATA
                                $select_q = "SELECT * FROM `contact_us` ORDER BY `sr_no` DESC";

                                $i = 1;

                                if($res = mysqli_query($con, $select_q)){

                                    while($row = mysqli_fetch_assoc($res)){
                                        $seen = '';
                                        if($row['seen']!=1){
                                                $seen = "<a href='?seen=$row[sr_no]' class='btn btn-sm btn-primary rounded-pill'>
                                                Mark as read
                                                </a>";
                                        }
                                        $seen.= "<a href='?del=$row[sr_no]' class='btn btn-sm btn-danger rounded-pill mt-2'>
                                                    Delete
                                                </a>";
                                        echo <<<data

                                        <tr>
                                            <td>$i</td>
                                            <td>$row[name]</td>
                                            <td>$row[email]</td>
                                            <td>$row[subject]</td>
                                            <td>$row[message]</td>
                                            <td>$row[date]</td>
                                            <td>
                                                $seen
                                            </td>
                                        </tr>

                                        data;

                                        $i++;
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php');?>
    <script src="scripts/carousel.js"></script>
</body>
</html>