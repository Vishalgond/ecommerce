<?php
include '../dbconnect/config.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from product where pid=$id";
    $result = mysqli_query($con,$query);
    if($result){
        echo "<script>
            alert('Product deleted successfully');
            window.location.href='product.php';
        </script>";
    }else{
        echo "Something went wrong".mysqli_error($con);
    }
}else{
    header('Location:product.php');
}