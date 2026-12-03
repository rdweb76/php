        <!-- 01. connection -->
<?php

    $conn = mysqli_connect('localhost','root','','crud1') or die("connection faild");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create</title>
</head>
<body>
    <h1>Student Recoard </h1>

    <form action="#" method="POST">
        <label>Name</label>
        <input type="text" name="name">
        <input type="submit" name="Save" value="Submit">
    </form>
</body>
</html>
            <!--02. $_POST get value -->
<?php 
    if(isset($_POST['Save'])){
        $name = $_POST['name'];

            // 03. Query Rady + Table  

        $insert = "INSERT INTO name VALUES('$name')";

            // 04. Save into Data base 

        mysqli_query($conn, $insert);
    }

            
?>