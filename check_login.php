<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>check</title>
</head>

<body>
  <?php
  // echo "<pre>";
  // print_r($_POST);
  // echo "</pre>";
  // exit();

  session_start();

  if (isset($_POST['mem_username'])) {
    //connection
    include("condb.php");
    //รับค่า user & mem_password       
    $mem_username = mysqli_real_escape_string($condb, $_POST['mem_username']);
    $mem_password = mysqli_real_escape_string($condb, sha1($_POST['mem_password']));
    //   echo $mem_username;
    //   echo "<br>";
    //   echo $mem_password;
    //   exit();
    $check = (trim($mem_username)) or (trim($mem_password));
    if ($check == '') {
      // echo '<script>';
      // echo "alert(\" username หรือ  password ไม่ถูกต้อง\");";
      // echo "window.history.back()";
      // echo '</script>';
      echo '<script>';
      echo 'Swal.fire({
        position: "center",
        icon: "error",
        title: "Please fill in information",
        showConfirmButton: false,
        timer: 1500
      }).then(($check) => {
        window.location.href = "index.php";
      });';
      echo '</script>';
    } //close if chk trim
    else {
      //query 
      $sql = "SELECT * FROM tbl_member 
                              WHERE mem_username='" . $mem_username . "' 
                              AND mem_password='" . $mem_password . "' ";
      $result = mysqli_query($condb, $sql);
      //   echo mysqli_num_rows($result);
      //   exit;
      if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION["mem_id"] = $row["mem_id"];
        $_SESSION["mem_name"] = $row["mem_name"];
        $_SESSION["ref_l_id"] = $row["ref_l_id"];
        $_SESSION["mem_img"] = $row["mem_img"];
        $_SESSION["mem_address"] = $row["mem_address"];
        //   print_r($_SESSION);//เห็นเฉพาะค่า
        //   var_dump($_SESSION);//เห็นจำนวนสตริง
        //   exit();
        if ($_SESSION["ref_l_id"] == "1") { //ถ้าเป็น admin ให้กระโดดไปหน้า admin_page.php
          echo '<script>';
          echo 'Swal.fire({
            position: "center",
            icon: "success",
            title: "Login successful",
            showConfirmButton: false,
            timer: 1500
          }).then(() => {
            window.location.href = "./admin/index.php";
          });';
          echo '</script>';
          // echo "Are Your Admin";
          // exit();
          // Header("Location: admin/");
        } elseif ($_SESSION["ref_l_id"] == "2") {
          echo '<script>';
          echo 'Swal.fire({
            position: "center",
            icon: "success",
            title: "Login successful",
            showConfirmButton: false,
            timer: 1500
          }).then(() => {
            window.location.href = "./member/index.php";
          });';
          echo '</script>';
          // Header("Location: member/");
        }
      } else {
        echo '<script>';
        echo 'Swal.fire({
          position: "center",
          icon: "error",
          title: "The username or password is incorrect.",
          showConfirmButton: false,
          timer: 1500
        }).then(() => {
          window.location.href = "index.php";
        });';
        echo '</script>';
      }
    } //close else chk trim
    //exit();
  } else {
    Header("Location: login.php"); //user & mem_password incorrect back to login again
  }
  ?>
</body>

</html>