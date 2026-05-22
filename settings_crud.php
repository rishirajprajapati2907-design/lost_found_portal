<?php

require('../inc/db_config.php');
require('../inc/essentials.php');

if(isset($_POST['general_data'])){
    $sql = "SELECT * FROM `settings` WHERE `sr_no`=?";
    $values = [1];
    $res = select($sql,$values,'i');
    $data = mysqli_fetch_assoc($res);
    echo json_encode($data);
}
if(isset($_POST['contacts'])){
    $sql = "SELECT * FROM `contact_details` WHERE `sr_no`=?";
    $values = [1];
    $res = select($sql,$values,"i");
    $data = mysqli_fetch_assoc($res);
    echo json_encode($data);
}
if (isset($_POST['update_contacts'])) {
    $pn1 = trim($_POST['pn1'] ?? '');
    $pn2 = trim($_POST['pn2'] ?? '');
    $github = trim($_POST['github'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $git = trim($_POST['git'] ?? '');

    $sql = "UPDATE `contact_details` SET `pn1`=?, `pn2`=?, `github`=?, `instagram`=?, `git`=? WHERE `sr_no`=?";
    $values = [$pn1, $pn2, $github, $instagram, $git, 1];
    $res = update($sql, $values, 'sssssi');

    if ($res) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}
if (isset($_POST['shutdown'])) {
    $shutdown = $_POST['shutdown'] == 1 ? 1 : 0;
    $sql = "UPDATE `settings` SET `shutdown`=? WHERE `sr_no`=?";
    $values = [$shutdown, 1];
    $res = update($sql, $values, 'ii');

    if ($res) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

if (isset($_POST['title']) && isset($_POST['about'])) {
    $portal_title = htmlspecialchars(trim($_POST['title']), ENT_QUOTES, 'UTF-8');
    $portal_about = htmlspecialchars(trim($_POST['about']), ENT_QUOTES, 'UTF-8');

    $sql = "UPDATE `settings` SET `portal_title`=?, `portal_about`=? WHERE `sr_no`=?";
    $values = [$portal_title, $portal_about, 1];
    $res = update($sql, $values, 'ssi');

    if ($res) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}


if(isset($_POST['add_member'])){
    $frm_data = filter($_POST);

    $img_r = uploadImage($_FILES['picture'],ABOUT_FOLDER);

    if($img_r == "invalid format"){
        return $img_r;
    }

    else if( $img_r == 'size cannot be greater then 10 MB'){
        return $img_r;
    }
    else{
        $q = "INSERT INTO `team_details`(`name`, `picture`) VALUES (?,?)";
        $values = [$frm_data['name'],$img_r];

        $res = insert($q,$values,"ss");

        echo $res;
    }
}

if(isset($_POST['add_members'])){
    $res = selectAll('team_details');


    while($row = mysqli_fetch_assoc($res)){
        $path = ABOUT_IMG_PATH;
        echo <<< data
             <div class="col-md-2 mb-3">
                <div class="card text-bg-dark text-white">
                    <img src="$path$row[picture]" class="card-img">
                    <div class="card-img-overlay text-end">
                        <button type="button" onclick="remove_member($row[sr_no])" class="btn btn-danger shadow-none btn-sm">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                    <p class="card-text text-center px-3 py-2">$row[name]</p>
                </div>
            </div>
        data;
    }
}

if(isset($_POST['remove_member'])){
    $frm_data = filter($_POST);
    $member_id = $frm_data['remove_member'];

    $prev_q = "SELECT * FROM `team_details` WHERE `sr_no`=?";
    $values = [$member_id];
    $res = select($prev_q,$values,'i');

    $img = mysqli_fetch_assoc($res);

    if(deleteImage($img['picture'],ABOUT_FOLDER)){
        $q = "DELETE FROM `team_details` WHERE `sr_no`=?";
        $res = delete($q,$values,'i');
        echo $res;
    }else{
        echo 0;
    }
}
?>
