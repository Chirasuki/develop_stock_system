<?php
session_start();
include('../condb.php');

if (isset($_POST['type_name'])) {

$id = mysqli_real_escape_string($condb, $_POST["id"]);

$name = mysqli_real_escape_string($condb, $_POST["type_name"]);

$sql = "UPDATE tbl_type SET 
              name = '$name'
    WHERE id=$id";

$result = mysqli_query($condb, $sql) or die("Error in query: $sql " . mysqli_error($condb) . "<br>$sql");
mysqli_close($condb);

if ($result) {
    echo "<script type='text/javascript'>";
    //echo "alert('แก้ไขข้อมูลเรียบร้อย');";
    echo "window.location = 'type_edit.php?p_id=$id&&type_edit=type_edit'; ";
    echo "</script>";
} else {
    echo "<script type='text/javascript'>";
    echo "window.location = 'type_edit.php?p_id=$id&&type_edit_error=type_edit_error'; ";
    echo "</script>";
}
}