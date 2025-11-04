<?php
$conn=new mysqli('localhost', 'root', '', 'btl');
if(!$conn){
    mysqli_query($conn, 'SET NAME utf8');
}
?>