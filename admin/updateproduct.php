<?php include '../dbconnect/config.php';
include 'layout/header.php';
$pnameerr=$imageerr=$caterr=$branderr=$pricerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['updateproduct'])){
        if($_FILES['image']['name'] !=''){
            $imagename = $_FILES['image']['name'];
            $tmpname = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmpname,'productimage/'.$imagename);
        }else{
            $imagename = $_POST['oldimg'];
        }
        $productname = $_POST['productname'];
        $id = $_POST['id'];
        $category = $_POST['category'];
        $brand = $_POST['brand'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $query = "Update product set 
        productname='$productname', category='$category',brand='$brand',
        price='$price',description='$description',image='$imagename' where pid=$id";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Product Updated successfully');
                window.location.href='product.php';
            </script>";
        }else{
            echo "Something went wrong".mysqli_error($con);
        }
    }
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $selquery = "Select * from product where pid=$id";
    $result = mysqli_query($con,$selquery);
    if(mysqli_num_rows($result)> 0){
        $row = mysqli_fetch_assoc($result);
    }
?>
<?php include 'layout/sidebar.php';?>
   <div class="addproduct">
    <div class="container">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-9">
                <h3 class="text-center">Update Product</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <input type="hidden" value="<?= $row['pid'];?>" name="id"/>
                        <label for="exampleInputPassword1" class="form-label fw-bold">PoroductName:</label>
                        <input type="text" class="form-control" value="<?= $row['productname'];?>" name="productname" placeholder="Enter your product name">
                        <small style="color:red"><?= $pnameerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Product Image:</label>
                        <input type="file" class="form-control" value="<?= $row['image'];?>" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <input type="hidden" value="<?= $row['image'];?>" name="oldimg"/>
                        <img src="productimage/<?= $row['image'];?>" height="50" width="50"/>
                        <small style="color:red"><?= $imageerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Category:</label>
                        <select class="form-control" name="category">
                            <option value="">--Select--</option>
                            <?php
                                $cat = "Select * from category";
                                $res = mysqli_query($con,$cat);
                                if(mysqli_num_rows($res) > 0){
                                    while($category = mysqli_fetch_assoc($res)){
                            ?>
                            <option <?php echo $row['category']==$category['categoryname'] ? 'selected' : '';?>  value="<?= $category['categoryname']?>"><?= $category['categoryname']?></option>
                            <?php }
                                }?>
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
                                    while($brand = mysqli_fetch_assoc($res)){
                            ?>
                            <option <?php echo $row['brand']==$brand['brandname'] ? 'selected' : '';?> value="<?= $brand['brandname']?>"><?= $brand['brandname']?></option>
                            <?php } 
                                }?>
                        </select>
                        <small style="color:red"><?= $branderr;?></small>

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Price:</label>
                        <input type="text" class="form-control" value="<?= $row['price'];?>" name="price" placeholder="Enter your productprice name">
                        <small style="color:red"><?= $pricerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Description:</label>
                        <input type="text" class="form-control" value="<?= $row['description'];?>" name="description" placeholder="Enter your description name">
                    </div>
                    <input type="submit" class="btn btn-primary" name="updateproduct" value="Update Product"/>
                </form>
            </div>
        </div>
    </div>
</div>
    <?php
}else{
    echo "<script>
            window.location.href='product.php';
        </script>";
}
?>