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

        $folder = 'uploads/doctors/'; // target folder for upload


        // if(move_uploaded_file($_FILES['new_photo_210060']['tmp_name'], $folder . $_FILES['new_photo_210060']['name'])){
            
        //     // success upload, get the photo name
        //     $photo = $_FILES['new_photo_210060']['name'];
        //     if($_POST['doc_photo_210060'] !== 'default.png') unlink($folder . $_POST['doc_photo_210060']); // delete old photo

        // } else $photo = $_POST['doc_photo_210060']; //jika tidak ganti foto, maka menggunakan foto lama pada hidden

        if(move_uploaded_file($_FILES['new_photo_210060']['tmp_name'], $folder . $_FILES['new_photo_210060']['name'])){
            
            // success upload, get the photo name
            $photo = $_FILES['new_photo_210060']['name'];
            if($_POST['doc_photo_210060'] !== 'default.png') unlink($folder . $_POST['doc_photo_210060']); // delete old photo

        } else $photo = $_POST['doc_photo_210060']; //jika tidak ganti foto, maka menggunakan foto lama pada hidden




        // sql query UPDATE SET WHERE
        $query = "UPDATE doc_210060 SET 
        doc_name_210060 = '$_POST[doc_name_210060]', 
        doc_gender_210060 = '$_POST[doc_gender_210060]',
        doc_age_210060 = '$_POST[doc_age_210060]',
        doc_address_210060 = '$_POST[doc_address_210060]',
        doc_phone_210060 = '$_POST[doc_phone_210060]',
        doc_photo_210060 = '$photo'
        WHERE doc_id_210060 = '$_POST[doc_id_210060]'
        ;";

            // run query
            $upload = mysqli_query($db_connection, $query);

            if($upload){ // check query result TRUE/success
                // success msg
                echo "<script> alert ('Edit doctor successfully !'); window.location.replace('read_doctor_210060.php'); </script>";
            } else {
                // failed msg
                echo "<script> alert ('Edit doctor failed !'); window.location.replace('read_doctor_210060.php'); </script>";
            }
        
    }
    // if(isset($_POST['save'])){ // chek variable POST from RFORM
    //     include "connection_210060.php"; //call connection php mysql

    //     $folder = 'uploads/doctors/'; // target folder for upload
    //     if(move_uploaded_file($_FILES['new_photo_210060']['tmp_name'], $folder . $_FILES['new_photo_210060']['name'])){
            
    //         // success upload, get the photo name
    //         $photo = $_FILES['new_photo_210060']['name'];
    //         if($_POST['doc_photo_210060'] !== 'default.png') unlink($folder . $_POST['doc_photo_210060']); // delete old photo

    //     } else $photo = $_POST['doc_photo_210060']; //jika tidak ganti foto, maka menggunakan foto lama pada hidden

    //         // make query for update photo
    //         $query = "UPDATE doc_210060 SET 
    //             doc_name_210060 = '$_POST[doc_name_210060]',
    //             doc_gender_210060 = '$_POST[doc_gender_210060]',
    //             doc_address_210060 = '$_POST[doc_address_210060]',
    //             doc_phone_210060 = '$_POST[doc_phone_210060]',
    //             doc_photo_210060='$photo'
    //             WHERE doc_id_210060 = '$_POST[doc_id_210060]';";
                        
    //         // run query
    //         $upload = mysqli_query($db_connection, $query);

    //         if($upload){ // check query result TRUE/success
    //             // success msg
    //             echo "<script> alert ('Edit doctor successfully !'); window.location.replace('read_doctor_210060.php'); </script>";
    //         } else {
    //             // failed msg
    //             echo "<script> alert ('Edit doctor failed !'); window.location.replace('read_doctor_210060.php'); </script>";
    //         }
    //     // failed upload
    // }

?>
<!-- <p><a href="read_doctor_210060.php">BACK TO D OCTORS LIST</a></p> -->
<!-- <script>window.location.replace("read_doctor_210060.php");</script> -->