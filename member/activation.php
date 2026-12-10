<?php

        if(!isset($_POST["aid"]) or !isset($_POST["email"])){
            die("Lack of necessary data");
        }
        if(!preg_match("/^[A-Za-z0-9]{40}$/",$_POST["aid"]) or !preg_match("/^[a-zA-Z0-9\_\.\+]{2,40}@[a-zA-Z0-9\-]{1,20}\.[A-Za-z0-9\.]{1,40}$/",$_POST["email"])){
            die("Invalid data format");
        }



	$link = mysqli_connect('localhost', 'jacky', 'kontol666420',"project");
	if ($link->connect_errno) {
	    die('Could not connect: ' . mysqli->connect_error);
	}

      $email=$_POST["email"];
      $aid=$_POST["aid"];
       $data=$link->query("SELECT name FROM member where email='{$email}' and aid='{$aid}'");
       if($data -> num_rows > 0){
               $response=array();
               $pid=sha1($_POST["email"]);
                while ($row = $data->fetch_row()) {
                             $response["email"]=$_POST["email"];                            
                             $response["pid"]=$pid;
                             $response["name"]=$row[0];
                             $response["status"]="1";
                             $response["recognized"]="0";
                   }

          
            if($link->query("UPDATE member set status='1' where email='{$email}'")){

                     session_id($pid);
                     session_start();
                     $_SESSION["status"]="1";
                     $_SESSION["name"]=$response["name"];
                     $_SESSION["recognized"]=$response["recognized"];
                     $_SESSION["email"]=$response["email"];
                     $_SESSION["pid"]=$pid;
                     header("Content-type: application/json; charset=utf-8");
	             print json_encode($response);

            }

       }
       else{
              print "0";
       }

       mysqli_close($link);
?>