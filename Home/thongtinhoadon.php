<?php 
session_start();
require "../Admin/connect.php"; 
$maphim="";
$time="";
$maghe="";
$tongtien="";
if(isset($_SESSION['maphim'])){
    $maphim=$_SESSION["maphim"];
}
if(isset($_SESSION['time'])){
    $time=$_SESSION["time"];
}
if(isset($_SESSION['maghe'])){
    $maghe=$_SESSION["maghe"];

}
if(isset($_SESSION['tongtien'])){
    $tongtien=$_SESSION["tongtien"];
}
$username="";
if(isset($_SESSION['username'])){
    $username=$_SESSION["username"];
}
$i=0;
$k = explode(",", $maghe);
foreach($k as $a){
    $i++;
}
$sql="INSERT INTO hoa_don (maphim,khung_gio,maghe,username,tong_tien,soluong) 
value ('$maphim','$time','$maghe','$username','$tongtien','$i')";
$conn->query($sql);
header("Location: ../Home/Index.php");
?>