<?php
session_start();
include('../condb.php');


if (isset($_POST['type_name'])) {
    $type_name = mysqli_real_escape_string($condb, $_POST["type_name"]);

    $add_type = "INSERT INTO tbl_type(name) VALUES('$type_name')";
    $add_type = mysqli_query($condb, $add_type);

    if ($add_type) {
        $_SESSION['add_type'] = true;
        echo 'ok';


        echo "<script type='text/javascript'>";
        echo "window.location = 'list_type.php'; ";
        echo "</script>";
    }
}
