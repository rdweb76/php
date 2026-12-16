<?php

include("Connection.php");

$id = $_GET['id'];

$query = "DELETE FROM data WHERE id = '$id'";

$delete = mysqli_query($connection, $query);

if($delete){
    header("Location: ../index.php");
    exit();
}
else{
    echo "Record Delete Failed";
}

?>