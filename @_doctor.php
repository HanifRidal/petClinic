<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Clinic Rizkyr</title>
</head>
<body>
    <h1>Rizkyr Clinic Pet</h1><hr>
    <h3>Form Add Doctor</h3>
    <Form method="post" action="create_doctor.php">
        <table>
            <tr>
                <td>Name</td>
                <td><input type="text" name="doctor_name_210012">
            </td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>
                <input type="radio" name="doctor_gender_210012" value="Male"> Male
                <input type="radio" name="doctor_gender_210012" value="Female"> Female
            </td>
            </tr>
            <tr>
                <td>Address</td>
                <td><input type="text" name="doctor_address_210012"></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><input type="text" name="doctor_phone_210012"></td>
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
    <p><a href="read_doctors_210012.php">CANCEL</a></p>
</body>
</html>