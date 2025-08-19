<?php 
session_start();
if(!isset($_SESSION['login'])) {
    echo "<script>alert('Please Login First !');window.location.replace('form_login_210060.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pet.css">
    <title>Hanif's Pet Clinic</title>
</head>
<body>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Add User</div>
                <?php
                    //call connection
                    include "connection_210060.php";

                    //makke query SELECT FROM WHERE
                    $query = "SELECT * FROM pet_210060 WHERE pet_id_210060 ='$_GET[pet_id]'";
                    
                    //run query
                    $pet = mysqli_query ($db_connection, $query);

                    //extract data from query result
                    $data1 = mysqli_fetch_assoc ($pet);

                    $querymed= "SELECT * FROM medical_210060 AS m, doc_210060 AS d WHERE m.pet_id_210060 ='$_GET[pet_id]' AND m.doctor_id_210060=d.doc_id_210060";
                    $medicals = mysqli_query($db_connection, $querymed);
                    
                ?>
                <table>
                    <tr>
                        <td>Pet Id/Name</td>
                        <td>: <?=$data1['pet_id_210060']?> / <?=$data1['pet_name_210060']?> </td>
                    </tr>
                    <tr>
                        <td>Pet Type/Gender/Age</td>
                        <td>: <?=$data1['pet_type_210060']?> / <?=$data1['pet_gender_210060']?> / <?=$data1['pet_age_210060']?> </td>
                    </tr>
                    <tr>
                        <td>Owner</td>
                        <td>: <?=$data1['pet_owner_210060']?> / <?=$data1['pet_address_210060']?> / <?=$data1['pet_phone_210060']?> </td>
                    </tr>
                </table>
                <p><a href="add_medical_210060.php?pet_id=<?=$data1['pet_id_210060']?>">Add New Record</a></p>
                <table border="1">
                    <tr>
                        <th>No</th>
                        <th>Date</th>
                        <th>Doctor</th>
                        <th>Symptom</th>
                        <th>Diagnosa</th>
                        <th>Treatment</th>
                        <th>Cost ($)</th>
                    </tr>

                    <!-- LOOP IF THE DATA NOT EMPTY -->
                    <?php
                        if(mysqli_num_rows($medicals) > 0) {
                            $i=1;
                            foreach ($medicals as $data2) :
                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= date('l, M-Y H:i:s', strtotime($data2['mr_date_210060'])) ?></td>
                        <td><?=$data2['doc_name_210060']?></td>
                        <td><?=$data2['symptom_210060']?></td>
                        <td><?=$data2['diagnose_210060']?></td>
                        <td><?=$data2['treatment_210060']?></td>
                        <td><?=$data2['cost_210060']?></td>
                    </tr>
                    <?php
                        endforeach;
                        } else {
                    ?>
                    <!-- will show if the data empty -->
                    <tr><td colspan="7" align="center">No Record!</td></tr>
                    <?php } ?>
                </table>
                <p><a href="read_pet_210060.php">Back to Pets List</a></p>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>

</body>
</html>