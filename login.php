<?php include 'layout/header.php';
include 'dbconnect/config.php';
$emailerr=$passerr=$failer="";
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['login'])){
        if(empty($_POST['email']) || $_POST['email']==''){
            $emailerr="*Please Enter your email";
        }else if(empty($_POST['password']) || $_POST['password']==''){
            $passerr="*Please Enter your password";
        }else{
            $email = $_POST['email'];
            $password = $_POST['password'];
            $query = "Select * from user where email='$email' && password='$password'";
            $result = mysqli_query($con,$query);
            if(mysqli_num_rows($result)==1){
                $data = mysqli_fetch_assoc($result);
                session_start();
                $_SESSION['name'] = $data['firstname'].' '.$data['lastname'];
                $_SESSION['email'] = $data['email'];
                $_SESSION['phone'] = $data['phone'];
                $_SESSION['role'] = $data['role'];
                $_SESSION['id'] = $data['id'];
                if($data['role']=='admin'){
                    header('Location:admin/dashboard.php');
                }else{
                    header('Location:dashboard.php');
                }
            }else{
                $failer = "*Your are entering wrong email and password";
            }
        }
    }
}
?>
<section class="contact-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-1 col-md-12 col-sm-12"></div>
            <div class="col-lg-10 contact-info col-md-12 col-sm-12">
                <h1 style="text-decoration:underline;">Sign Up</h1>
                <p style="color:red"><?= $failer;?></p>
                <form class="row g-3 mt-4 contact-form" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                    <div class="col-lg-12 col-md-12">
                        <label for="email">Email</label>
                        <input type="email" class="form-control news-field" name="email" id="email">
                        <small style="color:red"><?php echo $emailerr;?></small>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <label for="msg">Password</label>
                        <input type="password" name="password" id="msg" class="form-control" />
                        <small style="color:red"><?php echo $passerr;?></small>
                    </div>
                     <div class="col-auto">
                        <input type="submit" name="login" class="btn  mb-3 px-4 rounded-pill text-white news-field bg-dark" value="Sign In" style="background:#3b5d50;">
                        <a href="signup.php" class="ms-4">If you have not any account?</a>
                    </div> 
                    
                </form>
            </div>

        </div>

        <div class="col-lg-1 col-md-12 col-sm-12"></div>
    </div>
    </div>
</section>
<?php include 'layout/footer.php';?>