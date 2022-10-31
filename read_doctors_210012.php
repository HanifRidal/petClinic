<!DOCTYPE html>
<html>
<head>
    <title>Pet Clinic Rizkyr</title>
</head>
<body>
    <h1>Pet Clinic Rizkyr</h1><hr>
    <h3>Pets List</h3>
    <p><a href="@_doctor.php">Add New Doctors</a></p>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Phone</th>
        </tr>
        <?php
        include "connection_210012.php"; //call connection
        $query = "SELECT * FROM doctors_210012"; //make sql query
        $pets = mysqli_query($db_connection, $query);

        $i=1; //inntial counter for numbering
        foreach ($pets as $data) : // loop to extract data from database
        ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $data['doctor_name_210012']; ?></td>
            <td><?php echo $data['doctor_gender_210012']; ?></td>
            <td><?php echo $data['doctor_address_210012']; ?></td>
            <td><?php echo $data['doctor_phone_210012']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="index.php">BACK TO THE MENU</p>
</body>
</html>
