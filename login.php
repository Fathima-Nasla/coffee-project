<?php
$username=$_POST['fname'];
$email=$_POST['eaddress'];
$password=$_POST['password'];
$cpassword=$_POST['cpword'];

$con=mysqli_connect("localhost","root","","travelguide");
if($con){
    echo "successfully connected"."<br>";
}
else{
    echo "connection fail"."<br>";
}

$res=mysqli_query($con,"insert into login_form values('$username','$eaddress','$password','$cpassword')");
if($res){
    echo "save sucess"."<br>";
}
else{
    echo "un sucess"."<br>";
}
?>
