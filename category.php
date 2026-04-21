<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="Description" content="Empower your learning journey with our comprehensive online courses and tutorials. Explore a wide range of subjects, from technology and business to arts and sciences. Learn at your own pace and achieve your educational goals with our expertly crafted content.">
    <title>GeniusHub</title>
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Oswald&family=Roboto+Condensed&family=Roboto+Slab&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Indie+Flower&display=swap');
    </style>
    <link rel="stylesheet" href="category.css">
    <link rel="stylesheet" href="_header.css">
    <link rel="stylesheet" href="_footer.css">
</head>

<body>
    <?php include '_header.php'?>
    <div class="nav">
        <div class="nav-icon">
            <input type="checkbox" id="click-content-list">
            <span id="line-1" class="line-1"></span>
            <span id="line-2" class="line-2"></span>
            <span id="line-3" class="line-3"></span>
        </div>
    </div>
    <div class="content-list" id="content-list">
        <?php
            $id = $_GET['catid'];
            $sql = " SELECT * FROM `content_list` WHERE `cat_id` = $id";
            $result = mysqli_query($dbconnect, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $list_items = $row['list_items'];
                echo "<table>
                            <a href ='#$list_items'><span>$list_items</span></a>
                    </table>";
            } 
        ?>
    </div>
    <div class="card">
        <?php
            $id = $_GET['catid'];
            $sql = " SELECT * FROM `category` WHERE `ID` = $id";
            $result = mysqli_query($dbconnect, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $title = $row['title'];
                $about = $row['about'];
            } 
        ?>
        <div class="card-header">
            Tutorials
        </div>
        <div class="card-body">
            <h2 class="card-title">Welcome to
                <?PHP echo $title; ?> Tutorial
            </h2>
        </div>
    </div>
    <?php 
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        echo '<div class="content">';
        $file = 'tutorials/'.$title.'_tutorial.html';
        if(file_exists($file)){
            $readfile = fopen($file, 'r');
            echo fread($readfile, filesize($file));
            fclose($readfile);
        } else {
            echo '<h4><center>Unable to read this file.</center></h4>';
        }
        echo '</div>';
    }
?>
<?php include '_footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <script>
    let clickContentList = document.getElementById('click-content-list');
    clickContentList.onclick = () => {
        let contentList = document.getElementById('content-list');
        let line1 = document.getElementById('line-1');
        let line2 = document.getElementById('line-2');
        let line3 = document.getElementById('line-3');
        if (clickContentList.checked) {
            contentList.style.left = '0';
            line1.style.transform = 'rotate(45deg)';
            line2.style.opacity = '0';
            line3.style.transform = 'rotate(-45deg)';
        } else {
            contentList.style.left = '-20rem';
            line1.style.transform = 'rotate(0)';
            line2.style.opacity = '1';
            line3.style.transform = 'rotate(0)';
        }
    };
    </script>
    <?php 
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] = true) {
            echo"<script> const profile = document.getElementById('profile-dp');
            profile.onclick = () => {
                const profileDiv = document.getElementById('profile');
                if (profile.checked) {
                    profileDiv.style.display = 'block';
                } else {
                    profileDiv.style.display = 'none';
                }
            };</script>";
        }else{
            echo"<script>
                    let navBar = document.getElementById('nav-click');
                    navBar.onclick = () => {
                        let sideBar = document.getElementById('side-bar');
                        let bar1 = document.getElementById('bar1');
                        let bar2 = document.getElementById('bar2');
                        let bar3 = document.getElementById('bar3');
            
                        if (navBar.checked) {
                            sideBar.style.display = 'block';
                            bar1.style.transform = 'rotate(45deg)';
                            bar2.style.opacity = '0';
                            bar3.style.transform = 'rotate(-45deg)';
                        } else {
                        sideBar.style.display = 'none';
                        bar1.style.transform = 'rotate(0)';
                        bar2.style.opacity = '1';
                        bar3.style.transform = 'rotate(0)';
                        }
                    };
                </script>";
        }
            
    ?>
</body>

</html>