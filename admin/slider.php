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
                <a href="addslider.php"><button class="btn btn-primary">Add Slider</button></a>
                <table class="table" border="1">
                    <thead>
                        <tr>
                            <th scope="col">Slider ID</th>
                            <th scope="col">Slider Name</th>
                            <th scope="col">Content</th>
                            <th scope="col">Title</th>
                            <th scope="col">Button</th>
                            <th scope="col">Image</th>
                            <th scope="col">Create Date</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "Select * from slider";
                        $result= mysqli_query($con,$query);
                        if(mysqli_num_rows($result) > 0){
                            while($row=mysqli_fetch_assoc($result)){
                        
                        ?>
                        <tr>
                            <th scope="row"><?= $row['id'];?></th>
                            <td><?= $row['slidername'];?></td>
                            <td><?= $row['content'];?></td>
                            <td><?= $row['title'];?></td>
                            <td><?= $row['button'];?></td>
                            <td><img src="sliderimage/<?= $row['image'];?>" height="50" width="50"/></td>
                            <td><?= $row['timestamp'];?></td>
                            <td>
                                <a href="updateslider.php?id=<?= $row['id'];?>" class="mx-2"><i class="fa-solid fa-pen"></i></a>
                                <a href="deleteslider.php?id=<?= $row['id'];?>" class="mx-2"><i class="fa-regular fa-trash-can"></i></a>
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