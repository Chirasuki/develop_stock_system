<?php
$menu = "type"
?>
<?php include("header.php"); ?>
<?php
$type = "
SELECT * FROM tbl_type" or die("Error : " . mysqli_error($condb));
$type = mysqli_query($condb, $type);
//echo $query_product;
?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <h1>Type</h1>
    </div><!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <div class="card card-gray">
        <div class="card-header ">
            <h3 class="card-title">All categories</h3>
            <div align="right">



                <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> Add Type</button>
            </div>
        </div>
        <br>
        <div class="card-body">
            <div class="row">

                <div class="col-md-12">
                    <table id="example1" class="table table-bordered  table-hover table-striped">
                        <thead>
                            <tr class="danger">
                                <th width="10%">
                                    <center>No.</center>
                                </th>
                                <th width="50%">Type</th>
                                <th width="10%">Edit</th>
                                <th width="10%">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($type as $value) { ?>
                                <tr>
                                    <td><?php echo @$l += 1; ?></td>
                                    <td><?php echo $value['name'] ?></td>
                                    <td>
                                        <p style="margin-bottom: 10px;">
                                            <a href="type_edit.php?id=<?php echo $value['id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> Edit</a>
                                        </p>
                                    </td>
                                    <td>
                                        <a href="#" onclick="confirm_del_type(<?php echo $value['id']; ?>, '<?php echo $value['name'] ?>')" class="btn btn-danger"><i class="fas fas fa-trash"></i> Del</a>
                                    </td>
                                </tr>
                            <?php
                                @$total += $value['p_qty'];
                            }
                            //echo $total;
                            ?>

                        </tbody>
                    </table>
                    
                </div>

            </div>
        </div>
        <div class="card-footer">

        </div>

    </div>
</section>
<!-- /.content -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="type_db.php" method="POST">

            <input type="hidden" name="type" value="add">
            <div class="modal-content">
                <div class="modal-header bg-dark">
                    <h5 class="modal-title" id="exampleModalLabel">Add product type</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Type product </label>
                        <div class="col-sm-10">
                            <input name="type_name" type="text" required class="form-control" minlength="3" autocomplete="off">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Confirm</button>
                </div>
            </div>
        </form>
    </div>
</div>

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


    function confirm_del_type(id, item) {
        Swal.fire({
            title: "Want to delete a type ??",
            text: "Delete : " + item + " ?",
            imageUrl: '../ninja-removebg.png',
            imageWidth: 250,
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes",
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                del_type(id)
            }
        })
    }
    

    function del_type(id) {
        window.location.href = 'type_del.php?type_id='+id
    }
</script>

</body>

</html>