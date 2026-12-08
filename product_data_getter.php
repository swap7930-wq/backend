<?php

$start=isset($_REQUEST["start"]) ? $_REQUEST["start"] : 0;
$end=isset($_REQUEST["end"]) ? $_REQUEST["end"] : 5;

$path="../catalogue";
$fp=fopen($path,"r");
$data=fread($fp,filesize($path));
fclose($fp);

$data=json_decode($data,true);

$response=array();
$i=0;
foreach($data as $index=>$sub_data){

    if($i>=$start and $i<=$end){
        $response[$index]=$sub_data;        
    }
    $i=$i+1;

}

print json_encode($response);
die();



?>