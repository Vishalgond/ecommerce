<?php include 'layout/header.php';
include '../dbconnect/config.php';
$pnameerr=$caterr=$branderr=$pricerr=$imageerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['addcategory'])){
        if(empty($_POST['categoryname']) || $_POST['categoryname']==''){
            $pnameerr="*Please Enter your Product Name";
        }else{
            $category = $_POST['categoryname'];
            $query = "INSERT INTO category (categoryname) 
            values('$category')";
            $result = mysqli_query($con,$query);
            if($result){
                echo "<script>
                    alert('Your Category Added successfully');
                    window.location.href='category.php';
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
                <h3 class="text-center">Add Category</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label fw-bold">Category Name:</label>
                        <input type="text" class="form-control" name="categoryname" placeholder="Enter your product name">
                        <small style="color:red"><?= $pnameerr;?></small>
                    </div>
                    <input type="submit" class="btn btn-primary" name="addcategory" value="Add Category"/>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>