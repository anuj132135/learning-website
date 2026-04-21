<?php 
$showemailalert = false;
$showpassalert = false;
$showconform = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include '_dbconnect.php';
  $email = mysqli_real_escape_string($dbconnect, $_POST["email"]);
  $pass = mysqli_real_escape_string($dbconnect, $_POST["pass"]);
  $search = "SELECT * FROM `signup_data` WHERE email = '$email'";
  $result = mysqli_query($dbconnect, $search);
  $emailcount = mysqli_num_rows($result);
  if ($emailcount == 1) {
    $emailfetch = mysqli_fetch_assoc($result);
    $dbid= $emailfetch['ID'];
    $dbfullname = $emailfetch['Full_name'];
    $dbemail = $emailfetch['Email'];
    $dbpass = $emailfetch['Password'];
    $dbUploadImage = $emailfetch['Upload_image'];
    $passdecode = password_verify($pass, $dbpass);
    if ($passdecode) {
        $showconform = true;
        session_start();
        $_SESSION['loggedin'] = true;
        $_SESSION['ID'] = $dbid;
        $_SESSION['username'] = $dbfullname;
        $_SESSION['email'] = $dbemail;
        $_SESSION['upload_image'] = $dbUploadImage;
        header('location: index.php');
      } else {
        $showpassalert = true;
      }
    } else {
      $showemailalert = true;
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
        <strong>Success!</strong>You are logged in.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    if ($showemailalert) {
        echo
        ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Alert!</strong> Your email don\'t exists.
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
     ?>
    <div class="form">
        <form action="" method ="post">
            <h3>Log In</h3>
            <label for="email-id">Email ID :</label>
            <input type="email" name="email" id="email-id" required>
            <label for="pass">Password :</label>
            <input type="password" name="pass" id="pass" required>
            <input type="submit" name="submit">
            <small>Don't have an account ?  <a href="signup.php">signup</a></small>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
        </script>
    <script>

    </script>
</body>

</html>