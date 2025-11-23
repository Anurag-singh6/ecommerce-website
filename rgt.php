<?php
$fullname=$_POST['name'];
$item=$_POST['item'];
$quantity=$_POST['quantity'];
$address=$_POST['address'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];
$phonenumber=$_POST['phone'];
$email=$_POST['email'];
$date=$_POST['last_date'];


$conn=new mysqli('localhost','root','ajaytiwari@','orders');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt=$conn->prepare("insert into ecommerce(fullname,item,quantity,address,city,state,pincode,mobile,email,lastorderdate) values(?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssisssiisd",$fullname,$item,$quantity,$address,$city,$state,$pincode,$phonenumber,$email,$date);
    $stmt->execute();
    echo "<script>alert('Thanks! Now you can order our items.')</script>";
    $stmt->close();
    $conn->close();
}
?>