<?php include 'layout/header.php'; 
include '../dbconnect/config.php';?>
<?php include 'layout/sidebar.php';?>
<div class="productlist">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="text-center pt-3">User List</h3>
                <table class="table" border="1">
                    <thead>
                        <tr>
                            <th scope="col">Product ID</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">TotalPrice</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Address</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                        $query = 'Select * from user';
                        $result = mysqli_query($con,$query);
                        if(mysqli_num_rows($result)>0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?> 
                        <tr>
                            <th scope="row"><?= $row['id']?></th>
                            <td><?= $row['firstname']?></td>
                            <td><?= $row['lastname']?></td>
                            <td><?= $row['email']?></td>
                            <td><?= $row['phone']?></td>
                            <td><?= $row['role']?></td>
                            <td><?= $row['timestamp']?></td>
                            <td><a href="<?php echo "userupdate.php?id=$row[id]";?>" class="mx-2"><i class="fa-solid fa-pen"></i></a>
                            <a href='<?php echo "userdelete.php?id=$row[id]";?>' class="mx-2"><i class="fa-regular fa-trash-can"></i></a></td>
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