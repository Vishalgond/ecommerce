<?php
include '../dbconnect/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#Id</th>
      <th scope="col">First Name</th>
      <th scope="col">Last Name</th>
      <th scope="col">Email</th>
      <th scope="col">Phone</th>
      <th scope="col">Role</th>
      <th scope="col">Created At</th>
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
      <td><a class="btn btn-primary">Edit</a><a class="btn btn-danger">Delete</a></td>
    </tr>
    <?php
            }
        }
    ?>
  </tbody>
</table>
</body>
</html>
