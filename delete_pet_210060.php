<?php
    // echo $_POST ['pet_name_210060'] . "<br>";
    // echo $_POST ['pet_type_210060'] . "<br>";
    // echo $_POST ['pet_gender_210060'] . "<br>";
    // echo $_POST ['pet_age_210060'] . "<br>";
    // echo $_POST ['pet_owner_210060'] . "<br>";
    // echo $_POST ['pet_address_210060'] . "<br>";
    // echo $_POST ['pet_phone_210060'] . "<br>";

    if (isset($_GET['id'])) { //check variable GET from URL
        include "connection_210060.php"; // call connection

        // sql query DELETE FROM WHERE
        $query = "DELETE FROM pet_210060 WHERE pet_id_210060 = '$_GET[id]'";

        // run query
        $delete = mysqli_query ($db_connection, $query);

        if ($delete) { //check if query True / success
            // echo "<p>Pet deleted succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('Pet deleted succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>Pet delete failed !</p>"; //fail msg(html version)
            echo "<script> alert ('Pet delete failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_pet_210060.php">BACK TO PETS LIST</a></p> -->
<script>window.location.replace("read_pet_210060.php");</script>