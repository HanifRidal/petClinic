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
    <!-- <link rel="stylesheet" href="style.css"> -->
    <script src="test.js"></script>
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
                <p><a href="add_pet_210060.php">ADD NEW PET</a></p>
                <div class="title_table">Pet List</div>
                <table border="1" cellspacing="0" cellpadding="10">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Gender</th>
                        <th>Age (Month)</th>
                        <th>Photo</th>
                        <th>Owner</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th colspan="2">Action</th>
                    </tr>

                    <?php
                        include "connection_210060.php"; //call connection
                        $query = "SELECT * FROM pet_210060"; //make a sql query
                        $pets = mysqli_query($db_connection, $query); //run query
                        
                        $i = 1;
                        foreach ($pets as $data) : //loop to extract data from database
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><a href="medicals_210060.php?pet_id=<?= $data['pet_id_210060']; ?>"><?= $data['pet_name_210060']; ?></a></td>
                        <td><?= $data['pet_type_210060']; ?></td>
                        <td><?= $data['pet_gender_210060'] ?></td>
                        <td><?= $data['pet_age_210060'] ?></td>
                        <td align="center">
                            <img src="uploads/pets/<?= $data['pet_photo_210060'] ?>" width="50" height="50">
                            <a href="pet_photo_210060.php?id=<?= $data['pet_id_210060'] ?>">Change Photo</a>
                        </td>
                        <td><?= $data['pet_owner_210060'] ?></td>
                        <td><?= $data['pet_address_210060'] ?></td>
                        <td><?= $data['pet_phone_210060'] ?></td>
                        <td><a href="edit_pet_210060.php?id=<?= $data['pet_id_210060'] ?>">Edit Pet</a></td>
                        <td><a href="delete_pet_210060.php?id=<?= $data['pet_id_210060'] ?>" onclick="return confirm('Are you sure?')">Delete Pet</a></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div> 
</body>
</html>