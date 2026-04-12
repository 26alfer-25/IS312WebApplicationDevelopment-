<?php
// Connect to database
$conn = new mysqli("localhost","root", "IS312Lab2", "fru");
if ($conn->connect_error) {
    die("Connection failed: ". $conn->connect_error);

}

//Get from data
$code = $_POST['programCode'];
$name = $_POST['programName'];
$duration = $_POST['duration'];

//Inser into Program table

$sql = "INSERT INTO Program (ProgramCode, ,ProgramName, Duration) 
     VALUES ('$code','$name','$duration')";

if ($conn->query($sql)===TRUE) {
    echo "New program added successfully!";
}else{
    echo "Error." . $conn->error;
       
}

$conn->closed();
?>
