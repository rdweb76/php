            <!-- 01.  connection -->
<?php
if ($_SERVER['HTTP_HOST'] == 'localhost') {
    $connection = mysqli_connect('localhost', 'root', '', 'crud');
} else {
    $connection = mysqli_connect(
        'sql304.infinityfree.com',
        'if0_43602574',
        'YOUR_VPANEL_PASSWORD',
        'if0_43602574_crud'
    );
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
    <div class="create">
        <h1 class="Heading"></h1>
        <form action="" method="POST">
            <label>First Name</label>
            <input type="text" name="fname">

            <label>Last Name</label>
            <input type="text" name="lname">

            <label>Phone No</label>
            <input type="text" name="phone">

            <label>Email : </label>
            <input type="email" name="email">

            <button type="submit" name="save">Save</button>
        </form>
    </div>

</body>
</html>

<?php 

if(isset($_POST['save'])){

        // 02 Get Data from FORM

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

        // 03. readu Query

    $query = "INSERT INTO data values('$fname' , '$lname' ,'$phone' , '$email')";
    

        // 04.  Dava save karana

    $data = mysqli_query($connection,$query);
    

        // 05. Check Data save or not

    if($data){
        echo "Data Inserted";
    }
    else{
        echo "failed";
    }
}

?>