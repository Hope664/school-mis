<?php
//require "data.php";
try{
    if(!file_exists("dat.txt")){
        throw new Exception("file not found");
    }
    echo "file opened successfully";
}
catch(Exception $e){
    echo "Error: ".$e->getMessage();
}

?>