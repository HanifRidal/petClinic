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
                <div class="title">Form Add Medical</div>
                <?php 
                    //call connection php mysql
                    include "connection_210060.php";

                    //make query SELECT * FROM
                    $querypet = "SELECT * FROM pet_210060 WHERE pet_id_210060 = '$_GET[pet_id]'";

                    //run query
                    $pet = mysqli_query($db_connection, $querypet);

                    //extract data from query ressult
                    $data1 = mysqli_fetch_assoc($pet);

                    //make query SELECT FROM WHERE
                    $querydoc = "SELECT * FROM doc_210060";

                    //run query
                    $doc = mysqli_query($db_connection, $querydoc);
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
            
                <form method="post" action="create_medical_210060.php">
                    <table>
                        <tr>
                            <td>Doctor</td>
                            <td>
                                <select name="doctor_id_210060" required>
                                    <option value="">Choose</option>
                                    <?php 
                                        foreach ($doc as $data2) :
                                    ?>
                                    <option value="<?= $data2['doc_id_210060']  ?>"><?= $data2['doc_name_210060']  ?></option>
                                    <?php endforeach ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Symptom</td>
                            <td><textarea type="text" name="symptom_210060" required></textarea></td>
                        </tr>
                        <tr>
                            <td>Diagnose</td>
                            <td><textarea type="text" name="diagnose_210060" required></textarea></td>
                        </tr>
                        <tr>
                            <td>Treatment</td>
                            <td><textarea type="text" name="treatment_210060" required></textarea></td>
                        </tr>
                        <tr>
                            <td>Cost ($)</td>
                            <td><textarea type="number" name="cost_210060" required></textarea></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" name="save" value="SAVE">
                                <input type="reset" name="reset" value="RESET">
                                <input type="hidden" name="pet_id_210060" value="<?= $data1['pet_id_210060'] ?>"> 
                            </td>
                        </tr>
                    </table>
                </form>
                <button class="cancel"><a href="medicals_210060.php?pet_id=<?= $data1['pet_id_210060'] ?>">CANCEL</a></button>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    
</body>
</html>