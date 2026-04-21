<?php 
$showconform = false;
$showpassalert = false;
$showemailalert = false;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    include '_dbconnect.php';
    $name = mysqli_real_escape_string($dbconnect, $_POST["full_name"]);
    $email = mysqli_real_escape_string($dbconnect, $_POST["email_id"]);
    $pass = mysqli_real_escape_string($dbconnect, $_POST["pass"]);
    $cpass = mysqli_real_escape_string($dbconnect, $_POST["r_pass"]);
    $exist_email = "SELECT * FROM `signup_data` WHERE email = '$email'";
    $email_result = mysqli_query($dbconnect, $exist_email);
    $num = mysqli_num_rows($email_result);
    if($pass === $cpass && $num === 0){
        $hpass = password_hash($pass, PASSWORD_BCRYPT);
        $insert_data = "INSERT INTO `signup_data` (`ID`, `current_time`, `Full_name`, `Email`, `Password`, `CPassword`, `Upload_image`) VALUES (NULL, current_timestamp(), '$name', '$email', '$hpass', '$hpass', NULL)";
        $insert_result = mysqli_query($dbconnect, $insert_data);
        if($insert_result){
            $search = "SELECT * FROM `signup_data` WHERE email = '$email'";
            $result = mysqli_query($dbconnect, $search);
            $emailfetch = mysqli_fetch_assoc($result);
            $dbid= $emailfetch['ID'];
            $dbfullname = $emailfetch['Full_name'];
            $dbemail = $emailfetch['Email'];
            $dbUploadImage = $emailfetch['Upload_image'];
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['ID'] = $dbid;
            $_SESSION['username'] = $dbfullname;
            $_SESSION['email'] = $dbemail;
            $_SESSION['upload_image'] = $dbUploadImage;
            header("location: index.php");
            $showconform = true;
            exit;
        }
    } else {
        if ($pass !== $cpass) {
          $showpassalert = true;
        }
        if ($num > 0) {
          $showemailalert = true;
        }
      }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="Description" content="Empower your learning journey with our comprehensive online courses and tutorials. Explore a wide range of subjects, from technology and business to arts and sciences. Learn at your own pace and achieve your educational goals with our expertly crafted content.">
    <title>GeniusHub</title>
    <link rel="icon" type="image/x-icon" href="images\favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Oswald&family=Roboto+Condensed&family=Roboto+Slab&display=swap');
    </style>
    <link rel="stylesheet" href="form.css">
</head>

<body>
    <?php
        if ($showconform) {
            echo
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> Your account has been created.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
        if ($showpassalert) {
            echo
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Alert!</strong> Your password don\'t match.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
        if ($showemailalert) {
            echo
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Alert!</strong> Your email already exists.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
    ?>
    <div class="form">
        <form action="" method="post">
            <h3>SignUp</h3>
            <label for="full-name">Full Name :</label>
            <input type="text" name="full_name" id="full-name" required>
            <label for="email-id">Email ID :</label>
            <input type="email" name="email_id" id="email-id" required>
            <label for="pass">Password :</label>
            <input type="password" name="pass" id="pass" required>
            <label for="r-pass">Repeat Password :</label>
            <input type="password" name="r_pass" id="r-pass" required>
            <input type="submit" name="submit">
            <small>Already have an account? <a href="login.php">login</a></small>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <script>

    </script>
</body>

</html>