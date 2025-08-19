<?php
    // echo $_POST ['doc_name_210060'] . "<br>";
    // echo $_POST ['doc_type_210060'] . "<br>";
    // echo $_POST ['doc_gender_210060'] . "<br>";
    // echo $_POST ['doc_age_210060'] . "<br>";
    // echo $_POST ['doc_owner_210060'] . "<br>";
    // echo $_POST ['doc_address_210060'] . "<br>";
    // echo $_POST ['doc_phone_210060'] . "<br>";

    if (isset($_POST['save'])) { //check variable POST from FORM
        include "connection_210060.php"; // call connection

        // sql query INSERT INTO VALUES
        $query = "INSERT INTO doc_210060 (doc_name_210060, 
        doc_gender_210060, doc_age_210060, 
        doc_address_210060, doc_phone_210060) VALUES ('$_POST[doc_name_210060]', '$_POST[doc_gender_210060]', '$_POST[doc_age_210060]', '$_POST[doc_address_210060]', '$_POST[doc_phone_210060]')";

        // run query
        $create = mysqli_query ($db_connection, $query);

        if ($create) { //check if query True / success
            // echo "<p>Doctor added succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('Doctor added succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>Doctor add failed !</p>"; //fail msg(html version)
            echo "<script> alert ('Doctor add failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_doctor_210060.php">BACK TO docS LIST</a></p> -->
<script>window.location.replace("read_doctor_210060.php");</script>