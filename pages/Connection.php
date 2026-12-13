

<?php

if ($_SERVER['HTTP_HOST'] == 'localhost') {

    $connection = mysqli_connect('localhost', 'root', '', 'crud');

} else {

    $connection = mysqli_connect(
        'sql304.infinityfree.com',
        'if0_43602574',
        'TSl6mqnze8gp4',
        'if0_43602574_crud'
    );

}

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>


