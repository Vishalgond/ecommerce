<?php include 'layout/header.php';
include '../dbconnect/config.php';
$snameerr=$contenterr=$titleerr=$imageerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['addslider'])){
        if(empty($_POST['slidername']) || $_POST['slidername']==''){
            $snameerr="*Please Enter your Slider Name";
        }else if(empty($_POST['content']) || $_POST['content']==''){
            $contenterr="*Please Enter your Some Content";
        }else if(empty($_POST['title']) || $_POST['title']==''){
            $titleerr="*Please Enter your title";
        }else if((empty($_FILES['image']['name']) || $_FILES['image']['name']=='')){
            $imageerr="*Please Enter your slider image";
        }else{
            $imagename = $_FILES['image']['name'];
            $tmpname = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmpname,'sliderimage/'.$imagename);
            $slidername = $_POST['slidername'];
            $content = $_POST['content'];
            $title = $_POST['title'];
            $button = $_POST['button'];
            $query = "INSERT INTO slider (slidername,image,content,title,button) 
            values('$slidername','$imagename','$content','$title','$button')";
            $result = mysqli_query($con,$query);
            if($result){
                echo "<script>
                    alert('Your Slider Added successfully');
                    window.location.href='slider.php';
                </script>";
            }else{
                echo "Something went wrong".mysqli_error($con);
            }
        }
    }
}
?>
<?php include 'layout/sidebar.php';?>
<div class="addproduct">
    <div class="container">
        <div class="row">
            <div class="col-lg-2"></div>
            <div class="col-lg-8">
                <h3 class="text-center">Add Product</h3>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label fw-bold">Slider Name:</label>
                        <input type="text" class="form-control" name="slidername" placeholder="Enter your Slider name">
                        <small style="color:red"><?= $snameerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Slider Image:</label>
                        <input type="file" class="form-control" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <small style="color:red"><?= $imageerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Slider Content:</label>
                        <textarea name="content"></textarea>
                        <small style="color:red"><?= $contenterr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Title:</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter your productprice name">
                        <small style="color:red"><?= $titleerr;?></small>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label  fw-bold">Button:</label>
                        <input type="text" class="form-control" name="button" placeholder="Enter your productprice name">
                    </div>
                    <input type="submit" class="btn btn-primary" name="addslider" value="Add Slider"/>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>