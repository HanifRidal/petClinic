<?php
    // echo $_POST['doctor_name_210012'] . "<br>";
    // echo $_POST['doctor_gender_210012'] . "<br>";
    // echo $_POST['doctor_address_210012'] . "<br>";
    // echo $_POST['doctor_phone_210012'] . "<br>";

    if(isset($_POST)) { // check variable POST from FORM
        include "connection_210012.php"; // call connection php mysql
    
        // sql query INSERT INTO VALUES
        $query = "INSERT INTO doctors_210012 (doctor_name_210012, doctor_gender_210012, doctor_address_210012, doctor_phone_210012) 
        VALUES ('$_POST[doctor_name_210012]', '$_POST[doctor_gender_210012]', '$_POST[doctor_address_210012]', '$_POST[doctor_phone_210012]')";
    }
        // run query
        $create = mysqli_query($db_connection, $query);
    
        if($create){ // check if query TREU/success
            //echo "<p>Pet added succesfully</p>"; //success msg (html)
            echo "<script> alert('Doctor added succesfully !'); </script>"; //success msg (javascript)
        } else {
            //echo "<p>Pet add failed</p>"; //success msg (html)
            echo "<script> alert('Doctor add failed !'); </script>"; //success msg (javascript)
        }
?>

<!-- <p><a href="read_pet_210012.php">BACK TO PET LIST</a></p> -->
<script>window.location.replace("read_doctors_210012.php");</script>