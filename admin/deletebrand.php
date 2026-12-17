<?php
include '../dbconnect/config.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from brand where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Brand Deleted');
            window.location.href='brand.php';
        </script>";
    }else{
        echo mysqli_error($con);
    }
}else{
    header('Location:brand.php');
}