<?php
include '../dbconnect/config.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
   $query = "Delete from slider where id=$id"; 
   if(mysqli_query($con,$query)){
        echo "<script>
            alert('Slider Deleted successfully');
            window.location.href='slider.php';
        </script>";
   }else{
    echo mysqli_error($con);
   }
}else{
    header('Location:slider.php');
}