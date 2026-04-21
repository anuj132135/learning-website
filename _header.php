<?php
    include '_dbconnect.php';
    session_start();
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] = true) {
} else {
    $_SESSION['username'] = false;
    $_SESSION['email'] = false;
}
?>
<Header>
    <div class="logo">
        GeniusHub
    </div>
    <?php
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] = true) {
            if(isset($_FILES["image"])){
                $image_name = $_FILES["image"]["name"];
                $image_size = $_FILES["image"]["size"];
                $image_tmp = $_FILES["image"]["tmp_name"]; 
                $image_type = $_FILES["image"]["type"];
                $folder = "uploadDP/" . $image_name;
                $move_uploaded_file = move_uploaded_file($image_tmp, $folder);
                if($move_uploaded_file){
                    $user_name = $_SESSION['email'];
                    $image_name = $_FILES["image"]["name"];
                    $update_image = "UPDATE `signup_data` SET `Upload_image` = '$image_name' WHERE `Email` = '$user_name'";
                    $result = mysqli_query($dbconnect, $update_image);
                }
            }
            echo '<div class="profile-dp">';
                    if(isset($_FILES["image"])){        
                        $search = "SELECT * FROM `signup_data` WHERE `Email` LIKE '$user_name'";
                        $result = mysqli_query($dbconnect, $search);
                        $emailfetch = mysqli_fetch_assoc($result);
                        $updated_image = $emailfetch['Upload_image'];
                        echo '<img  src="uploadDP/'.$updated_image.'" alt="image">';
                    }else{
                        $user_name = $_SESSION['email'];
                        $search = "SELECT * FROM `signup_data` WHERE `Email` LIKE '$user_name'";
                        $result = mysqli_query($dbconnect, $search);
                        $emailfetch = mysqli_fetch_assoc($result);
                        $updated_image = $emailfetch['Upload_image'];
                          if($updated_image !== NULL){
                                    echo '<img  src="uploadDP/'.$updated_image.'" alt="image">';
                        }
                    }
                 echo' <input type="checkbox" id="profile-dp">
                  <p>&#11206;</p>
                  </div>';
        } else {
            echo '<div class="connection">
                    <button><a href="signup.php">Sign Up</a></button>
                    <button><a href="login.php">Login</a></button>
                    <div id="nav-icon">
                        <input type="checkbox" id="nav-click">
                        <span id="bar1"></span>
                        <span id="bar2"></span>
                        <span id="bar3"></span>
                    </div>
                </div>';
            }
        ?>
</Header>
<?php 
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] = true) {
            echo '<div class="profile" id="profile">
                    <center>
                        <form  method="POST" enctype="multipart/form-data">
                            <div class="profile-image">';
                            if(isset($_FILES["image"])){        
                                $search = "SELECT * FROM `signup_data` WHERE `Email` LIKE '$user_name'";
                                $result = mysqli_query($dbconnect, $search);
                                $emailfetch = mysqli_fetch_assoc($result);
                                $updated_image = $emailfetch['Upload_image'];
                                echo '<img src="uploadDP/'.$updated_image.'" alt="image" id = "uploaded-image">';
                            }else{
                                $user_name = $_SESSION['email'];
                                $search = "SELECT * FROM `signup_data` WHERE `Email` LIKE '$user_name'";
                                $result = mysqli_query($dbconnect, $search);
                                $emailfetch = mysqli_fetch_assoc($result);
                                $updated_image = $emailfetch['Upload_image'];
                                if($updated_image !== NULL){
                                    echo '<img src="uploadDP/'.$updated_image.'" alt="image" id = "uploaded-image">';
                                }
                            }  
                                echo '<input type="file" name="image" id="file">
                                <P class="fa fa-camera"></P>
                            </div>
                            <h3>'.$_SESSION['username'].'</h3>
                            <small>'.$_SESSION['email'].'</small>
                            <button><input type="submit" onclick="return validateForm()">change Profile</button>
                            <a href="profile.php">
                                <div class="profile_btn">Edit Profile</div>
                            </a>
                            <a href="logout.php">
                                <div class="profile_btn">Logout</div>
                            </a>
                        </form>
                    </center>
                </div>';
        }else{
            echo '<aside id="side-bar">
                    <a href="signup.php">Signup</a>
                    <a href="login.php">Login</a>
                </aside>';
        }
    ?>
    <script>
    function validateForm() {
        var fileInput = document.getElementById('file');
        if (fileInput.files.length === 0) {
            alert('Please select an image before submitting.');
            return false;
        }
        return true;
    }
    </script>   