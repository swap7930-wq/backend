<?php
if(!isset($_COOKIE["pid"])){
  die("0");
 
}

session_id($_COOKIE["pid"]);
session_start();

$id=str_replace(".","+",$_SESSION["email"]);
$path="../order/".$id;

if(!file_exists($path)){
   print "0";
}
else{
  

}

?>