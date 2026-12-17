<?php include 'layout/header.php';
include '../dbconnect/config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $id = $_POST['cid'];
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $response = $_POST['response'];
    $query = "Update contact set firstname='$fname',lastname='$lname',email='$email',
    message='$message',response='$response' where cid=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Response Send successfully to user');
            window.location.href='contact.php';
        </script>";
    }
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $selquery = "Select * from contact where cid=$id";
    $result = mysqli_query($con,$selquery);
    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
    }
?>
<?php include 'layout/sidebar.php';?>
<div class="container">
    <div class="row">
        <div class="col-lg-3 col-sm-2"></div>
        <div class="col-lg-9 col-sm-2">
            <h2>Update Contact</h2>
            <form id="form" class="row g-3 mt-4 contact-form" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                <div class="col-lg-6 col-md-6">
                    <label for="fname">First Name</label>
                    <input type="hidden" name="cid" value="<?= $data['cid']?>">
                    <input type="text" class="form-control news-field" value="<?= $data['firstname']?>" name="firstname"  id="fname">
                </div>
                <div class="col-lg-6 col-md-6">
                    <label for="lname">Last Name</label>
                    <input type="text" class="form-control news-field" value="<?= $data['lastname']?>" name="lastname" id="lname">

                </div>
                <div class="col-lg-12">
                <label for="lname">Email</label>
                    <input type="email" class="form-control news-field" value="<?= $data['email']?>" name="email" id="email">

                </div>
                <div class="col-lg-12">
                    <label for="msg">Message</label>
                    <textarea name="message" id="msg" class="form-control" rows="5" name="message" style="resize:none;"><?= $data['message']?></textarea>
                    
                </div>
                <div class="col-lg-12">
                    <label for="msg">Response</label>
                    <textarea name="response" id="msg" class="form-control" rows="5" style="resize:none;"><?= $data['response']?></textarea>
                    
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn  mb-3 px-4 rounded-pill text-white news-field bg-dark" style="background:#3b5d50;">
                         Send Response    
                    </button>
                </div> 
            </form>
        </div>
    </div>
</div>
<?php 
}
include 'layout/footer.php';?>