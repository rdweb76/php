<?php include("./pages/Connection.php");?>

            <!-- create Data -->

<?php


if(isset($_POST['Save'])){

    $name = $_POST['name'];
    $lname = $_POST['lname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

   $query = "INSERT INTO data (name, lname, phone, email)
          VALUES ('$name', '$lname', '$phone', '$email')";

    $querySave = mysqli_query($connection , $query);

    if($querySave){
        echo "<h1 style='color:green;'> Data has save Successfully </h1>";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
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

      <h1>
          <label>Name</label>
          <input type="text" name="name">
      </h1>

      <h1>
          <label>Last Name</label>
          <input type="text" name="lname">
      </h1>

      <h1>
          <label>Phone</label>
          <input type="text" name="phone">
      </h1>

      <h1>
          <label>Email</label>
          <input type="email" name="email">
      </h1>

        <button type="submit" name="Save">Save</button>
    </form>
</body>
</html>

    <h1>Display Data</h1>
            <!-- Display Data -->
    <table border="2" cellspacing="4" width="64%">
        <tr>
            <th width="4%">ID</th>
            <th width="10%">First Name</th>
            <th width="12%">Last Name</th>
            <th width="15%">Phone</th>
            <th width="18%">Email</th>
            <th width="15%">Action</th>
        </tr>
    

<?php 
    $query = "SELECT * FROM data";
    $show = mysqli_query($connection , $query);

    $totle = mysqli_num_rows($show);
    

        while($arrData = mysqli_fetch_assoc($show)){
            echo    "<tr>
                    <td>".$arrData['id']."</td>
                    <td>".$arrData['name']."</td>
                    <td>".$arrData['lname']."</td>
                    <td>".$arrData['phone']."</td>
                    <td>".$arrData['email']."</td>
                    <td><a href='pages/delete.php?id=".$arrData['id']."'>Delete</a>
                        <a href='pages/update.php?id=".$arrData['id']."'>Update</a>
</td>
                </tr>";
            };
    
?>
</table>