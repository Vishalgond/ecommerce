<?php include 'layout/header.php';
include '../dbconnect/config.php'; 
?>
<?php include 'layout/sidebar.php';?>
<div class="productlist">
    <div class="container">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-9">
                <h3 class="text-center pt-3">Product List</h3>
                <a href="addproduct.php"><button class="btn btn-primary">Add Product</button></a>
                <table class="table" border="1">
                    <thead>
                        <tr>
                            <th scope="col">Product ID</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Product Category</th>
                            <th scope="col">Brand</th>
                            <th scope="col">Price</th>
                            <th scope="col">Image</th>
                            <th scope="col">Description</th>
                            <th scope="col">Create Date</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "Select * from product";
                        $result= mysqli_query($con,$query);
                        if(mysqli_num_rows($result) > 0){
                            while($row=mysqli_fetch_assoc($result)){
                        
                        ?>
                        <tr>
                            <th scope="row"><?= $row['pid'];?></th>
                            <td><?= $row['productname'];?></td>
                            <td><?= $row['category'];?></td>
                            <td><?= $row['brand'];?></td>
                            <td><?= $row['price'];?></td>
                            <td><img src="productimage/<?= $row['image'];?>" height="50" width="50"/></td>
                            <td><?= $row['description'];?></td>
                            <td><?= $row['created_at'];?></td>
                            <td>
                                <a href="updateproduct.php?id=<?= $row['pid'];?>" class="mx-2"><i class="fa-solid fa-pen"></i></a>
                                <a href="deleteproduct.php?id=<?= $row['pid'];?>" class="mx-2"><i class="fa-regular fa-trash-can"></i></a>
                            </td>
                        </tr>
                        <?php
                                
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>