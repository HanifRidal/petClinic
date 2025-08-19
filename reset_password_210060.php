<?php
    include "connection_210060.php";
    if(isset($_GET['id'])) {
        $password = password_hash($_GET['type'], PASSWORD_DEFAULT);
        $query = "UPDATE user_210060 SET password_210060='$password' WHERE userid_210060='$_GET[id]'";
        $update = mysqli_query($db_connection, $query);
        if($update) {
            echo "<script> alert ('Reset Password Successed !')</script>";
        } else {
            echo "<script> alert ('Reset Password failed !')</script>";
        }   
    }
?>
<script>window.location.replace("read_user_210060.php");</script>