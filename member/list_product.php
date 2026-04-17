<?php
$menu = "product"
?>
<?php include("header.php"); ?>





<?php
if(isset($_GET['type']) && $_GET['type'] != '' && $_GET['type'] != 'all') {
    $query_product = "SELECT * FROM tbl_product WHERE p_type = '$_GET[type]'";
} else {
    $query_product = "SELECT * FROM tbl_product";
}

$rs_product = mysqli_query($condb, $query_product) or die("Error: " . mysqli_error($condb));



$type = "SELECT * FROM tbl_type";
$type = mysqli_query($condb, $type);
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
        <h1>Product</h1>
    </div><!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <div class="card card-gray">
        <div class="card-header ">
            <h3 class="card-title">Product list</h3>
            <div align="right">



                <!-- <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> เพิ่มข้อมูล สินค้า</button> -->

            </div>

        
        </div>
        
        
        <select onchange="get_type(event)" style="width: 220px;" class="form-control mt-3 ml-3">
            <option selected hidden>Type</option>
            <option value="all">All Type</option>
            <?php foreach($type as $value) { ?>
                <option value="<?php echo $value['id']; ?>">
                    <?php echo $value['name']; ?>
                </option>
            <?php } ?>
        </select>


        <br>
        <div class="card-body">
            <div class="row">

                <div class="col-md-12">
                    <table id="example1" class="table table-bordered  table-hover table-striped">
                        <thead>
                            <tr class="danger">
                                <th width="5%">
                                    <center>No.</center>
                                </th>
                                <th width="10%">Img</th>
                                <th width="20%">Name</th>
                                <th width="20%">Type</th>
                                <th width="10%">Price</th>
                                <th width="10%">Qty</th>

                                <!-- <th width="10%">edit</th>
                                <th width="10%">del</th> -->

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rs_product as $row_product) { ?>


                                <tr>
                                    <td><?php echo @$l += 1; ?></td>
                                    <td><img src="../p_img/<?php echo $row_product['p_img']; ?>" width="100%"></td>
                                    <td><?php echo $row_product['p_name']; ?></td>
                                    <td>
                                        <?php 
                                            $type_name = "SELECT * FROM tbl_type WHERE id = '$row_product[p_type]' ";
                                            $type_name = mysqli_query($condb, $type_name);
                                            $type_name = mysqli_fetch_array($type_name);
                                            echo $type_name['name']; 
                                        ?>
                                    </td>

                                    <td><?php echo number_format($row_product['p_price'],2); ?></td>
                                    <td><?php echo $row_product['p_qty'] < 0 ? '0' : $row_product['p_qty']; ?></td>


                                    <!-- <td>
                                        <p style="margin-bottom: 10px;">
                                            <a href="product_edit.php?p_id=<?php echo $row_product['p_id']; ?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i> edit</a>
                                        </p>
                                    </td>
                                    <td><a href="product_db.php?p_id=<?php echo $row_product['p_id']; ?>&&product=del" class="del-btn btn btn-danger"><i class="fas fas fa-trash"></i> del</a></td> -->

                                </tr>
                            <?php
                                @$total += $row_product['p_qty'];
                            }

                            //echo $total;
                            ?>
                        </tbody>
                    </table>
                    <?php if (isset($_GET['d'])) { ?>
                        <div class="flash-data" data-flashdata="<?php echo $_GET['d']; ?>"></div>
                    <?php } ?>
                    <script>
                        $('.del-btn').on('click', function(e) {
                            e.preventDefault();
                            const href = $(this).attr('href')
                            Swal.fire({
                                imageUrl: '../ninja-removebg.png',
                                imageWidth: 250,
                                //imageHeight: 100,
                                title: 'Want to delete a product  ?',
                                // icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Delete'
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
                    </script>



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
        <form action="product_db.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="product" value="add">
            <div class="modal-content">
                <div class="modal-header bg-dark">
                    <h5 class="modal-title" id="exampleModalLabel">เพิ่มข้อมูล สินค้า</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">ชื่อ </label>
                        <div class="col-sm-10">
                            <input name="p_name" type="text" required class="form-control"  autocomplete="off" placeholder="Product Name" minlength="3"/>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">ประเภท </label>
                        <div class="col-sm-10">


                            <select name="p_type" class="form-control" required>
                                <option value="" selected hidden>ประเภท</option>
                                <?php foreach($type as $value) { ?>
                                    <option value="<?php echo $value['id'] ?>">
                                        <?php echo $value['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    </span>
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Detail </label>
                        <div class="col-sm-10">
                            <textarea name="p_detail" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Price </label>
                        <div class="col-sm-10">
                            <input name="p_price" type="number" min="0" required class="form-control" placeholder="Price" minlength="3" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Qty </label>
                        <div class="col-sm-10">
                            <input name="p_qty" type="number" min="0" required class="form-control" placeholder="Qty" minlength="3" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">img</label>
                        <div class="col-sm-10">




                            เลือกไฟล์ใหม่<br>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="p_img" name="p_img" onchange="readURL(this);">
                                <label class="custom-file-label" for="file">Choose file</label>
                            </div>
                            <br><br>
                            <img id="blah" src="#" alt="your image" width="300" />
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


    function get_type(event) {
        window.location.href = 'list_product.php?type='+event.target.value
    }

</script>

</body>

</html>