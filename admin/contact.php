<?php include 'layout/header.php';
include '../dbconnect/config.php'; 
?>
<?php include 'layout/sidebar.php';?>
<div class="productlist">
    <div class="container">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-10">
                <h3 class="text-center pt-3">Contact List</h3>
                <table class="table" border="1">
                    <thead>
                        <tr>
                            <th scope="col">Contact ID</th>
                            <th scope="col">First Name</th>
                            <th scope="col">Last Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Message</th>
                            <th scope="col">Response</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "Select * from contact";
                        $result= mysqli_query($con,$query);
                        if(mysqli_num_rows($result) > 0){
                            while($row=mysqli_fetch_assoc($result)){
                        
                        ?>
                        <tr>
                            <th scope="row"><?= $row['cid'];?></th>
                            <td><?= $row['firstname'];?></td>
                            <td><?= $row['lastname'];?></td>
                            <td><?= $row['email'];?></td>
                            <td><?= $row['message'];?></td>
                            <td><?= $row['response'];?></td>
                            <td><?= $row['timestamp'];?></td>
                            <td>
                                <a href="updatecontact.php?id=<?= $row['cid'];?>" class="mx-2"><i class="fa-solid fa-pen"></i></a>
                                <a href="deletecontact.php?id=<?= $row['cid'];?>" class="mx-2"><i class="fa-regular fa-trash-can"></i></a>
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