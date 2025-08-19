<?php
    // echo $_POST ['doc_name_210060'] . "<br>";
    // echo $_POST ['doc_type_210060'] . "<br>";
    // echo $_POST ['doc_gender_210060'] . "<br>";
    // echo $_POST ['doc_age_210060'] . "<br>";
    // echo $_POST ['doc_owner_210060'] . "<br>";
    // echo $_POST ['doc_address_210060'] . "<br>";
    // echo $_POST ['doc_phone_210060'] . "<br>";

    if (isset($_GET['id'])) { //check variable GET from URL
        include "connection_210060.php"; // call connection

        // sql query DELETE FROM WHERE
        $query = "DELETE FROM doc_210060 WHERE doc_id_210060 = '$_GET[id]'";

        // run query
        $delete = mysqli_query ($db_connection, $query);

        if ($delete) { //check if query True / success
            // echo "<p>Doctor deleted succesfully !</p>";  //success msg(html version)
            echo "<script> alert ('Doctor deleted succesfully !')</script>";//success msg(js version)
        } else {
            // echo "<p>Doctor delete failed !</p>"; //fail msg(html version)
            echo "<script> alert ('Doctor delete failed !')</script>"; //fail msg(js version)
        }
    }
?>
<!-- <p><a href="read_doctor_210060.php">BACK TO DOCTORS LIST</a></p> -->
<script>window.location.replace("read_doctor_210060.php");</script>