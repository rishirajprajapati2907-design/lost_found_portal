<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once('admin/inc/db_config.php');
require_once('admin/inc/essentials.php');

if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['uId'];
$user = mysqli_fetch_assoc(select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1", [$user_id], 'i'));
if(!$user){
    header('Location: index.php');
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $frm_data = filter($_POST);

    $check = select(
        "SELECT * FROM `user_cred` WHERE (`email`=? OR `name`=?) AND `id`<>? LIMIT 1",
        [$frm_data['email'], $frm_data['name'], $user_id],
        'ssi'
    );

    if(mysqli_num_rows($check) > 0){
        $existing = mysqli_fetch_assoc($check);
        if($existing['email'] === $frm_data['email']){
            $error = 'Email already in use.';
        } elseif($existing['name'] === $frm_data['name']){
            $error = 'Name already in use.';
        }
    }

    $profile = $user['profile'];

    if(!$error && isset($_FILES['profile']) && $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE){
        $img = uploadUserImage($_FILES['profile']);
        if($img === 'invalid format' || $img === 'failed to upload' || $img === 'size cannot be greater then 10 MB'){
            $error = $img;
        } else {
            if(!empty($user['profile']) && file_exists(UPLOAD_IMAGE_PATH.USERS_FOLDER.$user['profile'])){
                @unlink(UPLOAD_IMAGE_PATH.USERS_FOLDER.$user['profile']);
            }
            $profile = $img;
        }
    }

    $password_sql = '';
    $types = 'ssi';
    $values = [$frm_data['name'], $frm_data['email'], $profile];

    if(!$error && ($frm_data['pass'] !== '' || $frm_data['cpass'] !== '')){
        if($frm_data['pass'] !== $frm_data['cpass']){
            $error = 'Passwords do not match.';
        } else {
            $password_sql = ', `password`=?';
            $types .= 's';
            $values[] = password_hash($frm_data['pass'], PASSWORD_BCRYPT);
        }
    }

    if(!$error){
        $types .= 'i';
        $values[] = $user_id;
        $update_q = "UPDATE `user_cred` SET `name`=?, `email`=?, `profile`=?{$password_sql} WHERE `id`=?";

        if(update($update_q, $values, $types)){
            $_SESSION['uName'] = $frm_data['name'];
            $_SESSION['uPic'] = $profile;
            $_SESSION['custom_alert'] = ['success', 'Profile updated successfully.'];
            header('Location: profile.php');
            exit;
        }
        $error = 'Unable to update profile. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <?php require_once('inc/links.php');?>
</head>
<body>
    <?php require('inc/header.php'); ?>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-4">My Profile</h3>

                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <div class="text-center mb-4">
                            <img src="<?php echo USERS_IMG_PATH . ($user['profile'] ?: 'default.png'); ?>" alt="Profile" class="rounded-circle" style="width:120px; height:120px; object-fit:cover;">
                        </div>

                        <form action="profile.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" name="profile" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                                <div class="form-text">Leave empty to keep current image.</div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="pass" class="form-control" placeholder="Enter new password">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="cpass" class="form-control" placeholder="Confirm new password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <a href="index.php" class="btn btn-secondary ms-2">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php'); ?>
</body>
</html>
