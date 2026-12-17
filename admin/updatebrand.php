<?php
include 'layout/header.php';
include '../dbconnect/config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['updatebrand'])){
        $id = $_POST['id'];
        $brand = $_POST['brandname'];
        $query = "Update brand set brandname='$brand' where id=$id";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Brand Updated');
                window.location.href = 'brand.php';
            </script>";
        }else{
            echo mysqli_error($con);
        }
    }
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $selquery = "Select * from brand where id=$id";
    $result = mysqli_query($con,$selquery);
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
    }

?>
<?php include 'layout/sidebar.php';?>
<div class="addproduct">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-sm-3"></div>
            <div class="col-lg-8 col-sm-9">
                <h3 class="text-center">Update Brand</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label fw-bold">Category Name:</label>
                        <input type='hidden' name="id" value="<?= $row['id']?>"/>
                        <input type="text" class="form-control" value="<?= $row['brandname']?>" name="brandname" placeholder="Enter your Brand name">
                    </div>
                    <input type="submit" class="btn btn-primary" name="updatebrand" value="Update Brand"/>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>
<?php }?>