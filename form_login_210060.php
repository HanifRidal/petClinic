<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pet.css">
    <title>Hanif's Pet Clinic</title>
</head>
<body>
    <div class="container">
        <?php
        include "header.php";
        ?>
        
        <main id="main">
            <div class="container_login">
                <form method="post" action="login_210060.php" >

                    <div class="colm-form">
                        <div class="form-container">
                            <label>Username:</label>
                            <input type="text" name="username_210060" placeholder="Enter Username" require>
                            <label>Password:</label>
                            <input type="password" name="password_210060" placeholder="Enter Password" require>
                            <button class="btn-login" name="login">Login</button>
                            <a href="add_user_staff_210060.php">Buat Akun Baru?</a>
                        </div>
                    </div>

                </form>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>

</html>