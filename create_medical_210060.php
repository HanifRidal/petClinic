<?php

    if(isset($_POST['save'])) {
        include 'connection_210060.php';

        $query = "INSERT INTO medical_210060 SET
            pet_id_210060        = '$_POST[pet_id_210060]', 
            doctor_id_210060     = '$_POST[doctor_id_210060]',
            symptom_210060       = '$_POST[symptom_210060]', 
            diagnose_210060      = '$_POST[diagnose_210060]', 
            treatment_210060     = '$_POST[treatment_210060]', 
            cost_210060          = '$_POST[cost_210060]' ";

        $create = mysqli_query($db_connection, $query);

        if($create){
            echo "<script> alert('Medical added succesfully !');</script>";
        }else{
            echo "<script> alert('Medical add failed !');</script>";
        }
    }

?>
<script> window.location.replace("medicals_210060.php?pet_id=<?= $_POST['pet_id_210060'] ?>")</script>