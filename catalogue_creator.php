<?php

$data=array("cx01"=>array("name"=>"product 1","harga"=>"10000","stok"=>"20"),
            "cx02"=>array("name"=>"product 2","harga"=>"15000","stok"=>"20"),
            "cx03"=>array("name"=>"product 3","harga"=>"20000","stok"=>"0"),
            "cx04"=>array("name"=>"product 4","harga"=>"25000","stok"=>"25"),
            "cx05"=>array("name"=>"product 5","harga"=>"20000","stok"=>"10"),
            "cx06"=>array("name"=>"product 6","harga"=>"30000","stok"=>"40"),
            "cx07"=>array("name"=>"product 7","harga"=>"25000","stok"=>"25"),
            "cx08"=>array("name"=>"product 8","harga"=>"10000","stok"=>"10"),
            "cx09"=>array("name"=>"product 9","harga"=>"50000","stok"=>"20"),
            "cx10"=>array("name"=>"product 10","harga"=>"30000","stok"=>"0"),
            "cx11"=>array("name"=>"product 11","harga"=>"15000","stok"=>"10")
            );

$data=json_encode($data);
$path="../catalogue";
$fp=fopen($path,"w");
fwrite($fp,$data);
fclose($fp);
die();



?>