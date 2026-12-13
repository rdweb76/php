<?php include("./pages/Connection.php");

echo "<pre>";
print_r($_POST);
echo "</pre>";
?>

            <!-- create Data -->

<?php


if(isset($_POST['Save'])){

    $name = $_POST['name'];
    $lname = $_POST['lname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $query = "INSERT INTO data values('$name' , '$lname', '$phone' , '$email')";

    $querySave = mysqli_query($connection , $query);

    if($querySave){
        echo "<h1 style='color:green;'> Data has save Successfully </h1>";
    }
    else{
        echo "<h1 style='color:red;'>Something Worng</h1>";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud</title>
</head>
<body>
    <h1>Create Recoard</h1>
    <form method="POST">

        <label>Name</label>
        <input type="text" name="name">

        <label>Last Name</label>
        <input type="text" name="lname">

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Email</label>
        <input type="email" name="email">

        <button type="submit" name="Save">Save</button>
    </form>
</body>
</html>

    <h1>Display Data</h1>
            <!-- Display Data -->
    <table border="2">
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone</th>
            <th>Email</th>
        </tr>
    

<?php 
    $query = "SELECT * FROM data";
    $show = mysqli_query($connection , $query);

    $totle = mysqli_num_rows($show);
    $arrData = mysqli_fetch_assoc($show);

        while($arrData = mysqli_fetch_assoc($show)){
            echo    "<tr>
                    <td>".$arrData['First Name']."</td>
                    <td>".$arrData['Last Name']."</td>
                    <td>".$arrData['Phone No']."</td>
                    <td>".$arrData['Email']."</td>
                </tr>";
            };
    
?>
</table>