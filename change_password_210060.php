<?php 
session_start();
if(!isset($_SESSION['login'])) {
    echo "<script>alert('Please Login First !');window.location.replace('form_login_210060.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pet.css">
    <script src="test.js"></script>
    <title>Hanif's Pet Clinic</title>
</head>
<body>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        <main id="main">
            <form method="post" action="update_password_210060.php" >
                <div>
                    <label>New Password :</label>
                    <input type="password" name="new_password_210060" class="field_class" placeholder="Enter Password" require>

                    <input type="submit" name="change" class="submit_login" value="CHANGE"></input>
                </div>
            </form>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>

</body>

</html>