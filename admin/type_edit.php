<?php
$menu = "edit"
?>

<?php include("header.php"); ?>

<?php
$value = $_GET['id'];
$type = "
SELECT * FROM tbl_type where id='$value'" or die("Error : " . mysqli_error($condb));
$type = mysqli_query($condb, $type);
//echo $query_product;
$row = mysqli_fetch_assoc($type);

?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
    </div><!-- /.container-fluid -->
</section>

<!-- Main content -->
<section class="content">

    <div class="card card-gray">
        <div class="card-header ">
            <h3 class="card-title">TypeProduct</h3>

        </div>
        <br>
        <div class="card-body">

            <div class="row">

                <div class="col-md-8">
                    <form action="type_update.php" method="POST">
                        <input type="hidden" name="type_edit" value="edit">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                        <div class="form-group row">
                            <label for="" class="col-sm-2 col-form-label">TypeProduct</label>
                            <div class="col-sm-10">
                                <input type="text" name="type_name" class="form-control" required value="<?php echo $row['name']; ?>">
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-primary btn-block">Update</button>
                        </div>


                    </form>







                </div>

            </div>


        </div>
        <div class="card-footer">

        </div>



    </div>












</section>
<!-- /.content -->







</div>

</div>


</div>
<div class="card-footer">

</div>



</div>
</section>
<!-- /.content -->

<?php include('footer.php'); ?>

<script>
    $(function() {
        $(".datatable").DataTable();
        // $('#example2').DataTable({
        //   "paging": true,
        //   "lengthChange": false,
        //   "searching": false,
        //   "ordering": true,
        //   "info": true,
        //   "autoWidth": false,
        // });
    });
</script>

</body>

</html>