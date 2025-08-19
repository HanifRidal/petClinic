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
    <title>Pet CLinic Hanif</title>
</head>
<body>
    <?php
        //call connection
        include "connection_210060.php";

        //makke query SELECT FROM WHERE
        $query = "SELECT * FROM user_210060 WHERE userid_210060 ='$_GET[id]'";
        
        //run query
        $user = mysqli_query ($db_connection, $query);

        //extract data from query result
        $data = mysqli_fetch_assoc ($user);
    ?>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Edit User</div>
                <form method="post" action="update_user_210060.php">
                    <table>
                        <tr>
                            <td>Name</td>
                            <td><input type="text" name="username_210060" value="<?=$data['username_210060']?>" required></td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td>
                                <select name="usertype_210060" required="">
                                    <option value="">Choose</option>
                                    <option value="Staff" <?= ($data['usertype_210060'])=='Staff'?'selected':''?>>Staff</option>
                                    <option value="Manager" <?= ($data['usertype_210060'])=='Manager'?'selected':''?>>Manager</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Fullname</td>
                            <td><input type="text" name="fullname_210060" value="<?=$data['fullname_210060']?>" required=""></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" name="save" value="SAVE">
                                <input type="reset" name="reset" value="RESET">
                                <input type="hidden" name="userid_210060" value="<?=$data['userid_210060']?>">
                            </td>
                        </tr>

                    </table>
                </form>
                <p><a href="read_user_210060.php">CANCEL</a></p>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>

</body>
</html>