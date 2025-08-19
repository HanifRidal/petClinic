<?php
    // echo $_POST ['pet_name_210060'] . "<br>";
    // echo $_POST ['pet_type_210060'] . "<br>";
    // echo $_POST ['pet_gender_210060'] . "<br>";
    // echo $_POST ['pet_age_210060'] . "<br>";
    // echo $_POST ['pet_owner_210060'] . "<br>";
    // echo $_POST ['pet_address_210060'] . "<br>";
    // echo $_POST ['pet_phone_210060'] . "<br>";

    if (isset($_POST['save'])) { //check variable POST from FORM
        include "connection_210060.php"; // call connection

        // sql query INSERT INTO VALUES
        $query = "INSERT INTO pet_210060 (pet_name_210060, pet_type_210060, 
        pet_gender_210060, pet_age_210060, pet_owner_210060, 
        pet_address_210060, pet_phone_210060) VALUES ('$_POST[pet_name_210060]', '$_POST[pet_type_210060]', '$_POST[pet_gender_210060]', '$_POST[pet_age_210060]', '$_POST[pet_owner_210060]', '$_POST[pet_address_210060]', '$_POST[pet_phone_210060]')";

        // run query
        $create = mysqli_query ($db_connection, $query);

        if ($create) { //check if query True / success
            // echo "<p>Pet added succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('Pet added succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>Pet add failed !</p>"; //fail msg(html version)
            echo "<script> alert ('Pet add failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_pet_210060.php">BACK TO PETS LIST</a></p> -->
<script>window.location.replace("read_pet_210060.php");</script>