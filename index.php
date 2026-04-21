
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Oswald&family=Roboto+Condensed&family=Roboto+Slab&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Indie+Flower&display=swap');
    </style>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="_header.css">
    <link rel="stylesheet" href="_footer.css">
</head>

<body>
    <?php include '_header.php'?>
    <main>
        <h1>Committed to <br>lifelong learning <br>anywhere.</h1>
        <p>At my website, we are dedicated to unlo cking the doors to a world of learning and growth. <br>Education is
            not just a destination; it's a journey that empowers individuals to explore their potential, <br> expand
            their horizons, and achieve their dreams.....</p>
    </main>
    <h1 id="cat-hading">category</h1>
    <div class="category">
        <?php 
            $sql = "SELECT * FROM `category`";
            $result = mysqli_query($dbconnect, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            echo' <div class="card">
                    <img src=" images/'.$row['title'].'.jpg" class="card-img-top" alt="Images">
                    <div class="card-body">
                        <h5 class="card-title">'.$row['title'].'</h5>';?>
        <?php
                            if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] = true) {
                                echo '<a href="category.php?catid=' . $row['ID'] . '" class="btn">' . $row['title'] . ' Tutorial</a>';
                            } else {
                                echo '<a href="login.php" class="btn ">'.$row['title'].' Tutorial</a>';
                            }
                        ?>
        <?php
        echo'</div>
    </div>';
    }

    ?>


    </div>
    <?php include '_footer.php'?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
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