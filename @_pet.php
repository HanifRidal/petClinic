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
    <Form method="post" action="create_pet_210012.php">
        <table>
            <tr>
                <td>Name</td>
                <td><input type="text" name="pet_name_210012">
            </td>
            </tr>
            <tr>
                <td>Type</td>
                <td>
                    <select name="pet_type_210012">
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
                <input type="radio" name="pet_gender_210012" value="Male"> Male
                <input type="radio" name="pet_gender_210012" value="Female"> Female
            </td>
            </tr>
            <tr>
                <td>Age</td>
                <td><input type="number" name="pet_age_210012"></td>
            </tr>
            <tr>
                <td>Owner</td>
                <td><input type="owner" name="pet_owner_210012"></td>
            </tr>
            <tr>
                <td>Address</td>
                <td><input type="text" name="pet_address_210012"></td>
            </tr>
            <tr>
                <td>Phone</td>
                <td><input type="text" name="pet_phone_210012"></td>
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
    <p><a href="read_pet_210012.php">CANCEL</a></p>
</body>
</html>