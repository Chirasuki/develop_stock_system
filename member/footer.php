</div>
<!-- /.content-wrapper -->

<footer class="main-footer">
  <div class="float-right d-none d-sm-block">
    <!-- <b>Version</b> 2.2.0 -->
  </div>
  <strong>Copyright &copy; Develop Stock System <a href="#">Natthaphon | Noppthrat</a>.</strong> All rights
  reserved.
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->



<script src="../assets/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../assets/bootstrap.bundle.min.js"></script>

<!-- Select2 -->
<script src="../assets/select2.full.min.js"></script>
<!-- DataTables -->
<script src="../assets/jquery.dataTables.js"></script>
<script src="../assets/dataTables.bootstrap4.js"></script>
<script src="../assets/tagsinput.js?v=1"></script>

<script src="../assets/sweetalert2@9.js"></script>

<script src="../assets/adminlte.min.js"></script>

<!-- AdminLTE App -->
<script src="../assets/demo.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="assets/dist/js/demo.js"></script> -->


<script>
  $(document).ready(function() {
    //$('.sidebar-menu').tree();
    //$('.select2').select2();
    //Initialize Select2 Elements
    $('.select2').select2({
      theme: 'bootstrap4'
    })
  })
</script>

<script>
  $(function() {

    // cb(start, end);
    // $('#createContactModal').modal('show')
    $('#example1').DataTable({
      "order": [
        [0, "desc"]
      ],
      "lengthMenu": [
        [10, 25, 50, -1],
        [10, 25, 50, "All"]
      ],

    });



  });
</script>

<?php if (isset($_GET['save_ok'])) { ?>
  <script>
    Swal.fire({
      title: 'Success',
      text: 'Order recorded successfully',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>


<?php if (isset($_GET['mem_error'])) { ?>
  <script>
    Swal.fire({
      title: 'Error',
      text: 'Duplicate Username information',
      icon: 'error',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>


<?php if (isset($_GET['mem_add'])) { ?>
  <script>
    Swal.fire({
      title: 'Success',
      text: 'Data saved successfully',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>

<?php if (isset($_GET['mem_edit'])) { ?>
  <script>
    Swal.fire({
      title: 'Success',
      text: 'Edit information of | <?php echo $row['mem_name']; ?> sucfusuccessfullylly',
      icon: 'success',
      confirmButtonText: 'OK'
    }).then(function() {
      window.location.href = 'list_mem.php';
    });
  </script>
<?php } ?>

<?php if (isset($_GET['mem_del'])) { ?>
  <script>
    Swal.fire({
      title: 'Succeed',
      text: 'Successfully deleted data',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>

<?php if (isset($_GET['mem_no'])) { ?>
  <script>
    Swal.fire({
      title: 'Error',
      text: 'not accessible',
      icon: 'error',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>

<?php if (isset($_SESSION['product_add'])) { ?>
  <script>
    Swal.fire({
      title: 'Success',
      text: 'Successfully added products',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php }
unset($_SESSION['product_add']); ?>

<?php if (isset($_SESSION['add_type'])) { ?>
  <script>
    Swal.fire({
      title: 'Success',
      text: 'Add a finished product type',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php }
unset($_SESSION['add_type']); ?>

<?php if (isset($_GET['type_edit'])) { ?>
  <script>
    Swal.fire({
      title: 'Succeed',
      text: 'Successfully edited product type',
      icon: 'success',
      confirmButtonText: 'OK'
    }).then(function() {
      window.location.href = 'list_type.php';
    });
  </script>
<?php } ?>

<?php if (isset($_SESSION['del_type'])) { ?>
  <script>
    Swal.fire({
      title: 'Succeed',
      text: 'Successfully deleted product type',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php }
unset($_SESSION['del_type']); ?>


<?php if (isset($_GET['product_edit'])) { ?>
  <script>
    Swal.fire({
      title: 'Succeed',
      text: 'Edit product information | <?php echo $row['p_name']; ?> Successfully',
      icon: 'success',
      confirmButtonText: 'OK'
    }).then(function() {
      window.location.href = 'list_product.php';
    });
  </script>
<?php } ?>

<?php if (isset($_GET['product_del'])) { ?>
  <script>
    Swal.fire({
      title: 'Succeed',
      text: 'Successfully deleted product information',
      icon: 'success',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>

<?php if (isset($_GET['product_no'])) { ?>
  <script>
    Swal.fire({
      title: 'Error',
      text: 'not accessible',
      icon: 'error',
      confirmButtonText: 'OK'
    })
  </script>
<?php } ?>