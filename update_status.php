<?php
session_start();
if(!isset($_SESSION['user_id'])) exit();
$data = json_decode(file_get_contents('php://input'),true);
if(!isset($data['id'],$data['status'])) exit();

$servername="localhost";
$username="root";
$password="";
$dbname="GlamTrack";
$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error) die("Connection failed");

$id = intval($data['id']);
$status = $data['status'];
$userEmail = $_SESSION['user_email'];

if($status=='rescheduled' && isset($data['new_date'],$data['new_time'])){
    $new_date = $data['new_date'];
    $new_time = $data['new_time'];
    $stmt=$conn->prepare("UPDATE appointments SET status=?, appointment_date=?, appointment_time=? WHERE id=? AND user_email=?");
    $stmt->bind_param("sssis",$status,$new_date,$new_time,$id,$userEmail);
    $stmt->execute();
    $stmt->close();
}else{
    $stmt=$conn->prepare("UPDATE appointments SET status=? WHERE id=? AND user_email=?");
    $stmt->bind_param("sis",$status,$id,$userEmail);
    $stmt->execute();
    $stmt->close();
}

// Return updated counts
$statuses=['upcoming','canceled','rescheduled'];
$counts=[];
foreach($statuses as $s){
    $stmt=$conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE user_email=? AND status=?");
    $stmt->bind_param("ss",$userEmail,$s);
    $stmt->execute();
    $res=$stmt->get_result();
    $row=$res->fetch_assoc();
    $counts[$s]=$row['total'];
    $stmt->close();
}
$conn->close();
echo json_encode(['success'=>true,'counts'=>$counts]);
?>
