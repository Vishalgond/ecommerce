<?php
include '../dbconnect/config.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from category where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
                alert('Category Deleted');
                window.location.href='category.php';
            </script>";
    }else{
        echo mysqli_error($con);
    }
}else{
    header('Location:category.php');
}
?>