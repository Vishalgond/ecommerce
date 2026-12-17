<?php include 'layout/header.php';
include '../dbconnect/config.php'; 
?>
<?php include 'layout/sidebar.php';?>
<div class="productlist">
    <div class="container">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-10">
                <h3 class="text-center pt-3">Category List</h3>
                <a href="addcategory.php"><button class="btn btn-primary">Add Category</button></a>
                <table class="table" border="1">
                    <thead>
                        <tr>
                            <th scope="col">Category ID</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "Select * from category";
                        $result= mysqli_query($con,$query);
                        if(mysqli_num_rows($result) > 0){
                            while($row=mysqli_fetch_assoc($result)){
                        
                        ?>
                        <tr>
                            <th scope="row"><?= $row['id'];?></th>
                            <td><?= $row['categoryname'];?></td>
                            <td><?= $row['timestamp'];?></td>
                            <td>
                                <a href="updatecategory.php?id=<?= $row['id'];?>" class="mx-2"><i class="fa-solid fa-pen"></i></a>
                                <a href="deletecategory.php?id=<?= $row['id'];?>" class="mx-2"><i class="fa-regular fa-trash-can"></i></a>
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