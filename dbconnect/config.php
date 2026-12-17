<?php
$con=mysqli_connect("localhost","root","","furniture");
if(!$con)
{
    die("connection failed ".mysqli_error_connect($con));
}