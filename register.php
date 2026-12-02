<?php
$username=$_POST['username'];
$password=$_POST['password'];
$confirmpswrd=$_POST['confirmpswrd'];
$mail=$_POST['mail'];

$con=mysqli_connect("localhost","root","","naslaproject");
if($con){
    echo "connection sucessfully"."<br>";
}else{
    echo "connection failed"."<br>";
}
$res=mysqli_query($con,"insert into Reg_form values('$username','$password','$confirmpswrd','$mail')");
if($res){
    echo "save successfully"."<br>";
}else{
    echo "save failed">"<br>";
}
?>