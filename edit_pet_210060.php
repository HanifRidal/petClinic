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
    <title>Pet CLinic Hanif</title>
</head>
<body>
    <?php
        //call connection
        include "connection_210060.php";

        //makke query SELECT FROM WHERE
        $query = "SELECT * FROM pet_210060 WHERE pet_id_210060 ='$_GET[id]'";
        
        //run query
        $pet = mysqli_query ($db_connection, $query);

        //extract data from query result
        $data = mysqli_fetch_assoc ($pet);
    ?>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Edit Pet</div>
                <form method="post" action="update_pet_210060.php">
                    <table>
                        <tr>
                            <td>Name</td>
                            <td><input type="text" name="pet_name_210060" value="<?=$data['pet_name_210060']?>" required></td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td>
                                <select name="pet_type_210060" required="">
                                    <option value="">Choose</option>
                                    <option value="Cat" <?= ($data['pet_type_210060'])=='Cat'?'selected':''?> >Cat</option>
                                    <option value="Dog" <?= ($data['pet_type_210060'])=='Dog'?'selected':''?>>Dog</option>
                                    <option value="Reptil" <?= ($data['pet_type_210060'])=='Reptil'?'selected':''?>>Reptil</option>
                                    <option value="Bird" <?= ($data['pet_type_210060'])=='Bird'?'selected':''?>>Bird</option>
                                    <option value="Rodent" <?= ($data['pet_type_210060'])=='Rodent'?'selected':''?>>Rodent</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Gender</td>
                            <td>
                                <input type="radio" name="pet_gender_210060" value="Male" <?= ($data['pet_gender_210060'])=='Male'?'checked':''?> required=""> Male |
                                <input type="radio" name="pet_gender_210060" value="Female" <?= ($data['pet_gender_210060'])=='Female'?'checked':''?> required=""> Female 
                            </td>
                        </tr>
                        <tr>
                            <td>Age</td>
                            <td><input type="number" name="pet_age_210060" value="<?=$data['pet_age_210060']?>" required=""></td>
                        </tr>
                        <tr>
                            <td>Owner</td>
                            <td><input type="text" name="pet_owner_210060" value="<?=$data['pet_owner_210060']?>" required=""></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><textarea name="pet_address_210060" required=""><?=$data['pet_address_210060']?></textarea></td>
                        </tr>
                        <tr>
                            <td>Phone</td>
                            <td><input type="number" name="pet_phone_210060" value="<?=$data['pet_phone_210060']?>" required=""></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" name="save" value="SAVE">
                                <input type="reset" name="reset" value="RESET">
                                <input type="hidden" name="pet_id_210060" value="<?=$data['pet_id_210060']?>">
                            </td>
                        </tr>
                    </table>
                </form>
                <p><a href="read_pet_210060.php">CANCEL</a></p>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    
</body>
</html>