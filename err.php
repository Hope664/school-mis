<?php
$file =file_put_contents('data.txt','wowoowofiudeifrd ')or die("An error occured while reading the file");
$file1 = file_put_contents("data.txt","\n we are appending to this fiel",FILE_APPEND);
$rocky =file_get_contents('data.txt');
#$content = file_get_contents('data.txt') or die('There was an error');
echo $rocky;

?>