<?php 
    session_start();
    include('../condb.php');
    if (isset($_GET['type_id']) && $_GET['type_id'] != '') {
        $del_type = "DELETE FROM tbl_type WHERE id = '$_GET[type_id]' ";
        $del_type = mysqli_query($condb, $del_type);
    
        if ($del_type) {
            $_SESSION['del_type'] = true;
            echo 'ok';
            echo "<script>window.location.href='list_type.php'</script>";
        }
    }
