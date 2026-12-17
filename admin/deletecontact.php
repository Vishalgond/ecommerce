<?php
include "../dbconnect/config.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from contact where cid=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Contact deleted');
            window.location.href='contact.php';
        </script>";
    }else{
        echo mysqli_error($con);
    }
}else{
    header('Location:contact.php');
}