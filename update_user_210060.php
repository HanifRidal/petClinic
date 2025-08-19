<?php
    if (isset($_POST['save'])) { //check variable POST from FORM
        include "connection_210060.php"; // call connection

        // sql query UPDATE SET WHERE
        $query = "UPDATE user_210060 SET 
        username_210060 = '$_POST[username_210060]', 
        password_210060 = '$_POST[password_210060]',
        usertype_210060 = '$_POST[usertype_210060]',
        fullname_210060 = '$_POST[fullname_210060]'
        WHERE userid_210060 = '$_POST[userid_210060]'
        ";

        // run query
        $update = mysqli_query ($db_connection, $query);

        if ($update) { //check if query True / success
            // echo "<p>User updated succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('User updated succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>User update failed !</p>"; //fail msg(html version)
            echo "<script> alert ('User update failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_user_210060.php">BACK TO USERS LIST</a></p> -->
<script>window.location.replace("read_user_210060.php");</script>