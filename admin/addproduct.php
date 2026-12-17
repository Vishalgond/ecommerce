<?php include 'layout/header.php';
include '../dbconnect/config.php';
$pnameerr=$caterr=$branderr=$pricerr=$imageerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['addproduct'])){
        if(empty($_POST['productname']) || $_POST['productname']==''){
            $pnameerr="*Please Enter your Product Name";
        }else if(empty($_POST['category']) || $_POST['category']==''){
            $caterr="*Please Enter your category";
        }else if(empty($_POST['brand']) || $_POST['brand']==''){
            $branderr="*Please Enter your brand";
        }else if(empty($_POST['price']) || $_POST['price']==''){
            $pricerr="*Please Enter your price";
        }else if((empty($_FILES['image']['name']) || $_FILES['image']['name']=='')){
            $imageerr="*Please Enter your product image";
        }else{
            $imagename = $_FILES['image']['name'];
            $tmpname = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmpname,'productimage/'.$imagename);
            $productname = $_POST['productname'];
            $category = $_POST['category'];
            $brand = $_POST['brand'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $query = "INSERT INTO product (productname,category,brand,price,image,description) 
            values('$productname','$category','$brand','$price','$imagename','$description')";
            $result = mysqli_query($con,$query);
            if($result){
                echo "<script>
                    alert('Your Product Added successfully');
                    window.location.href='product.php';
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
                <h3 class="text-center">Add Product</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label fw-bold">PoroductName:</label>
                        <input type="text" class="form-control" name="productname" placeholder="Enter your product name">
                        <small style="color:red"><?= $pnameerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Product Image:</label>
                        <input type="file" class="form-control" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <small style="color:red"><?= $imageerr;?></small>
                    </div>
                    <div class="mb-3">
                        <?php
                           
                           
                               

                        ?>
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Category:</label>
                        <select class="form-control" name="category">
                            <option value="">--Select--</option>
                            <?php
                                $cat = "Select * from category";
                                $res = mysqli_query($con,$cat);
                                if(mysqli_num_rows($res) > 0){
                                while($row = mysqli_fetch_assoc($res)){
                            ?>
                            <option value="<?= $row['categoryname'];?>"><?= ucFirst($row['categoryname']);?></option>
                            <?php
                                } 
                            }
                            ?>
                        </select>
                        <small style="color:red"><?= $caterr;?></small>

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Brand:</label>
                        <select class="form-control" name="brand">
                            <option value="">--Select--</option>

                            <?php
                                $cat = "Select * from brand";
                                $res = mysqli_query($con,$cat);
                                if(mysqli_num_rows($res) > 0){
                                while($row = mysqli_fetch_assoc($res)){
                            ?>
                            <option value="<?= $row['brandname'];?>"><?= ucFirst($row['brandname']);?></option>
                            <?php
                                } 
                            }
                            ?>
                        </select>
                        <small style="color:red"><?= $branderr;?></small>

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Price:</label>
                        <input type="text" class="form-control" name="price" placeholder="Enter your productprice name">
                        <small style="color:red"><?= $pricerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Description:</label>
                        <input type="text" class="form-control" name="description" placeholder="Enter your description name">
                    </div>
                    <input type="submit" class="btn btn-primary" name="addproduct" value="Add Product"/>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>