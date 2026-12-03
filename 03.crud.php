<?php 
       
    // mysqli_report(MYSQLI_REPORT_OFF);
    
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud 3</title>
</head>
<body>
    <h1>Form data</h1>
    <form method="POST">

        <label >Name</label>
        <input type="text" name="name">

        <label>Last Name</label>
        <input type="text" name="lname">

        <label >Phone</label>
        <input type="text" name="phone">

        <label>Email</label>
        <input type="email" name="email">
        <button type="submit" name="Save">Save</button>
    </form>
</body>
</html>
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
            echo  "<h1 style='color:red;'>Something Worng</h1>";
        }
       
    }

?>