<?php
session_start();
if(!isset($_SESSION['admin_id'])){ echo json_encode(['success'=>false]); exit(); }

$conn = new mysqli("localhost","root","","GlamTrack");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$id = intval($_POST['id']);
$stmt = $conn->prepare("DELETE FROM appointments WHERE id=?");
$stmt->bind_param("i",$id);
$success = $stmt->execute();
$stmt->close();

// Update counts
$statuses = ['upcoming','canceled','rescheduled'];
$counts=[];
foreach($statuses as $s){
    $res = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status='$s'");
    $row = $res->fetch_assoc();
    $counts[$s]=$row['total'];
}
$conn->close();
echo json_encode(['success'=>$success,'counts'=>$counts]);
?>
