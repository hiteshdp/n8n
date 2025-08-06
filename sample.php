<?php
// bad php code with poor standards

function getuserdetails($id){
  $conn = mysqli_connect("localhost","root","","testdb");
  if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
  }
  $sql = "SELECT * from users where id=".$id;
  $result = mysqli_query($conn,$sql);
  if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
      echo "Name: ".$row['name']." Email: ".$row['email'];
    }
  }
  else{
    echo "No user found";
  }
  mysqli_close($conn);
}

$id = $_GET['id'];
getuserdetails($id);
?>
