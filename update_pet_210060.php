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

        // sql query UPDATE SET WHERE
        $query = "UPDATE pet_210060 SET 
        pet_name_210060 = '$_POST[pet_name_210060]',
        pet_type_210060 = '$_POST[pet_type_210060]', 
        pet_gender_210060 = '$_POST[pet_gender_210060]',
        pet_age_210060 = '$_POST[pet_age_210060]',
        pet_owner_210060 = '$_POST[pet_owner_210060]',
        pet_address_210060 = '$_POST[pet_address_210060]',
        pet_phone_210060 = '$_POST[pet_phone_210060]'
        WHERE pet_id_210060 = '$_POST[pet_id_210060]'
        ";

        // run query
        $update = mysqli_query ($db_connection, $query);

        if ($update) { //check if query True / success
            // echo "<p>Pet updated succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('Pet updated succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>Pet update failed !</p>"; //fail msg(html version)
            echo "<script> alert ('Pet update failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_pet_210060.php">BACK TO PETS LIST</a></p> -->
<script>window.location.replace("read_pet_210060.php");</script>