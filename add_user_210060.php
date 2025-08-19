<?php 
session_start();
if(!isset($_SESSION['login'])) {
    echo "<script>alert('Please Login First !');window.location.replace('form_login_210060.php');</script>";
}
if($_SESSION['usertype'] != 'Manager') {
    echo "<script>alert('Access Forbidden !');window.location.replace('form_login_210060.php');</script>";
}
?>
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
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Add User</div>
                <form method="post" action="create_user_210060.php">
                    <table>
                        <tbody>
                            <tr>
                                <td>Name</td>
                                <td><input type="text" name="username_210060" required=""></td>
                            </tr>
                            <tr>
                                <td>Type</td>
                                <td>
                                    <select name="usertype_210060" required="">
                                        <option value="">Choose</option>
                                        <option value="Staff">Staff</option>
                                        <option value="Manager">Manager</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Fullname</td>
                                <td><input type="text" name="fullname_210060" required=""></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    <input type="submit" name="save" value="SAVE">
                                    <input type="reset" name="reset" value="RESET">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    
    <p><a href="read_user_210060.php">CANCEL</a></p>
</body>
</html>