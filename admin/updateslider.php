<?php include '../dbconnect/config.php';
include 'layout/header.php';
$pnameerr=$imageerr=$caterr=$branderr=$pricerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['updateslider'])){
        if($_FILES['image']['name'] !=''){
            $imagename = $_FILES['image']['name'];
            $tmpname = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmpname,'sliderimage/'.$imagename);
        }else{
            $imagename = $_POST['oldimg'];
        }
        $slidername = $_POST['slidername'];
        $id = $_POST['id'];
        $content = $_POST['content'];
        $title = $_POST['title'];
        $button = $_POST['button'];
        $query = "Update slider set 
        slidername='$slidername',image='$imagename', content='$content',title='$title',
        button='$button' where id=$id";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('SLider Updated successfully');
                window.location.href='slider.php';
            </script>";
        }else{
            echo "Something went wrong".mysqli_error($con);
        }
    }
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $selquery = "Select * from slider where id=$id";
    $result = mysqli_query($con,$selquery);
    if(mysqli_num_rows($result)> 0){
        $row = mysqli_fetch_assoc($result);
    }
?>
<?php include 'layout/sidebar.php';?>
   <div class="addproduct">
    <div class="container">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-9">
                <h3 class="text-center">Update Product</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <input type="hidden" value="<?= $row['id'];?>" name="id"/>
                        <label for="exampleInputPassword1" class="form-label fw-bold">Slider Name:</label>
                        <input type="text" class="form-control" value="<?= $row['slidername'];?>" name="slidername" placeholder="Enter your slider name">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Slider Image:</label>
                        <input type="file" class="form-control" value="<?= $row['image'];?>" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <input type="hidden" value="<?= $row['image'];?>" name="oldimg"/>
                        <img src="sliderimage/<?= $row['image'];?>" height="50" width="50"/>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Slider Content:</label>
                        <textarea name="content"><?= $row['content']?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Title:</label>
                        <input type="text" class="form-control" value="<?= $row['title'];?>" name="title" placeholder="Enter your Slider Button">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Button:</label>
                        <input type="text" class="form-control" value="<?= $row['button'];?>" name="button" placeholder="Enter your Slider Button">
                    </div>
                    <input type="submit" class="btn btn-primary" name="updateslider" value="Update Slider"/>
                </form>
            </div>
        </div>
    </div>
</div>
    <?php
}else{
    echo "<script>
            window.location.href='slider.php';
        </script>";
}
?>