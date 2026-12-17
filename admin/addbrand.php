<?php include 'layout/header.php';
include '../dbconnect/config.php';
$pnameerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['addbrand'])){
        if(empty($_POST['brandname']) || $_POST['brandname']==''){
            $pnameerr="*Please Enter your Brand Name";
        }else{
            $brand = $_POST['brandname'];
            $query = "INSERT INTO brand (brandname) 
            values('$brand')";
            $result = mysqli_query($con,$query);
            if($result){
                echo "<script>
                    alert('Your Brand Added successfully');
                    window.location.href='brand.php';
                </script>";
            }else{
                echo "Something went wrong".mysqli_error($con);
            }
        }
    }
}
?>
<?php include 'layout/sidebar.php';?>
<div class="addproduct">
    <div class="container">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-8">
                <h3 class="text-center">Add Brand</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label fw-bold">Category Name:</label>
                        <input type="text" class="form-control" name="brandname" placeholder="Enter your Brand name">
                        <small style="color:red"><?= $pnameerr;?></small>
                    </div>
                    <input type="submit" class="btn btn-primary" name="addbrand" value="Add Brand"/>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>