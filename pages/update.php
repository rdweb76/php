<?php 
    include("Connection.php");

    $id = $_GET['id'];

    $data = "SELECT * FROM data WHERE id = '$id'";

    $show = mysqli_query($connection , $data);

    $arrData = mysqli_fetch_assoc($show);

    echo "<pre>";
print_r($arrData);
echo "</pre>";

?>
<input type="text" name="name" value="<?php echo $arrData['name']; ?>">
   