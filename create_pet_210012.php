<?php
   // echo $_POST['pet_name_210012'] . "<br>";
   // echo $_POST['pet_type_210012'] . "<br>";
   // echo $_POST['pet_gender_210012'] . "<br>";
   // echo $_POST['pet_age_210012'] . "<br>";
   // echo $_POST['pet_owner_210012'] . "<br>";
   // echo $_POST['pet_address_210012'] . "<br>";
   // echo $_POST['pet_phone_210012'] . "<br>";

if(isset($_POST)) {
    include "connection_210012.php";
    $nama = $_POST['pet_name_210012'];
    $type = $_POST['pet_type_210012'];
    $gender = $_POST['pet_gender_210012'];
    $age = $_POST['pet_age_210012'];
    $owner = $_POST['pet_owner_210012'];
    $address = $_POST['pet_address_210012'];
    $phone = $_POST['pet_phone_210012'];

    $query = "INSERT INTO pets_210012 SET pet_name_210012='$nama', pet_type_210012='$type', pet_gender_210012='$gender', pet_age_210012='$age', pet_owner_210012='$owner', pet_address_210012='$address', pet_phone_210012='$phone'";

    $create = mysqli_query($db_connection, $query);

    if($create) {
        echo "<p>Pet added sucessfully !</p>";
    } else {
        echo "<p>Pet add failed !</p>";
    }
} 
?>
<p><a href="read_pet_210012.php">BACK TO PETS LIST</a></p>