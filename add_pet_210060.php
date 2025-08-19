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
                <div class="title">Form Add Pet</div>
                <form method="post" action="create_pet_210060.php" enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td>Name</td>
                            <td><input type="text" name="pet_name_210060" required=""></td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td>
                                <select name="pet_type_210060" required="">
                                    <option value="">Choose</option>
                                    <option value="Cat">Cat</option>
                                    <option value="Dog">Dog</option>
                                    <option value="Reptil">Reptil</option>
                                    <option value="Bird">Bird</option>
                                    <option value="Rodent">Rodent</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Gender</td>
                            <td>
                                <input type="radio" name="pet_gender_210060" value="Male" required=""> Male |
                                <input type="radio" name="pet_gender_210060" value="Female" required=""> Female 
                            </td>
                        </tr>
                        <tr>
                            <td>Age</td>
                            <td><input type="number" name="pet_age_210060" required=""></td>
                        </tr>
                        <tr>
                            <td>Owner</td>
                            <td><input type="text" name="pet_owner_210060" required=""></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><textarea name="pet_address_210060" required=""></textarea></td>
                        </tr>
                        <tr>
                            <td>Phone</td>
                            <td><input type="number" name="pet_phone_210060" required=""></td>
                        </tr>

                        <tr>
                            <td>Photo</td>
                            <td> <input class="add-input" type="file" name="photo" required></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" name="save" value="SAVE">
                                <input type="reset" name="reset" value="RESET">
                            </td>
                        </tr>
                    </table>
                </form>
                </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    
    <p><a href="read_pet_210060.php">CANCEL</a></p>
</body>
</html>