<?php
include '../dbconnect/config.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from user where id=$id";
    $result = mysqli_query($con,$query);
    if($result){
        echo "<script>
            alert('Your data deleted');
            window.location.href='userlist.php';
        </script>";
    }else{
        echo "Something went wrong".mysqli_error($con);
    }
}else{
    header('Location:userlist.php');
}