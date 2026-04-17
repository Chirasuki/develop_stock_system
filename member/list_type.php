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
<script src="http://code.jquery.com/jquery-latest.js"></script>
<script type="text/javascript">
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#blah').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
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



                <!-- <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มประเภทสินค้า</button> -->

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
                                <th width="90%">Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($type as $value) { ?>


                                <tr>
                                    <td><?php echo @$l += 1; ?></td>
                                    <td><?php echo $value['name'] ?></td>
                                 
                                </tr>
                            <?php
                                @$total += $value['p_qty'];
                            }
                            //echo $total;
                            ?>
                        </tbody>
                    </table>
                    <?php if (isset($_GET['d'])) { ?>
                        <div class="flash-data" data-flashdata="<?php echo $_GET['d']; ?>"></div>
                    <?php } ?>
                    <!-- <script>
                        $('.del-btn').on('click', function(e) {
                            e.preventDefault();
                            const href = $(this).attr('href')
                            Swal.fire({
                                imageUrl: '../ninja-removebg.png',
                                imageWidth: 250,
                                //imageHeight: 100,
                                title: 'Are you sure to delete?',
                                text: "You won't be able to revert this!",
                                // icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Yes, delete it!'
                            }).then((result) => {
                                if (result.value) {
                                    document.location.href = href;

                                }
                            })
                        })
                        const flashdata = $('.flash-data').data('flashdata')
                        if (flashdata) {
                            swal.fire({
                                type: 'success',
                                title: 'Record Deleted',
                                text: 'Record has been deleted',
                                icon: 'success'
                            })
                        }
                    </script> -->

                </div>

            </div>
        </div>
        <div class="card-footer">

        </div>

    </div>




</section>
<!-- /.content -->
<!-- <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="product_type_db.php" method="POST">

            <input type="hidden" name="product" value="add">
            <div class="modal-content">
                <div class="modal-header bg-dark">
                    <h5 class="modal-title" id="exampleModalLabel">เพิ่มประเภทสินค้า</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">ประเภทสินค้า </label>
                        <div class="col-sm-10">
                            <input name="type_name" type="text" required class="form-control" minlength="3">
                        </div>
                    </div>

                  
        



                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ยืนยัน</button>
                </div>
            </div>
        </form>
    </div>
</div> -->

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