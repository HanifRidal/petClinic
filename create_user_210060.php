<?php
    if (isset($_POST['save'])) { //check variable POST from FORM
        include "connection_210060.php"; // call connection

        //
        $password = password_hash($_POST['usertype_210060'], PASSWORD_DEFAULT);

        // sql query INSERT INTO VALUES
        $query = "INSERT INTO user_210060 (username_210060, password_210060, usertype_210060, fullname_210060) 
        VALUES ('$_POST[username_210060]', '$password',  '$_POST[usertype_210060]', '$_POST[fullname_210060]' )";

        // run query
        $create = mysqli_query ($db_connection, $query);

        if ($create) { //check if query True / success
            // echo "<p>User added succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('User added succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>User add failed !</p>"; //fail msg(html version)
            echo "<script> alert ('User add failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_user_210060.php">BACK TO USERS LIST</a></p> -->
<script>window.location.replace("read_user_210060.php");</script>