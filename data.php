<?php
function customError($errno, $errstr) {
    echo "$errno $errstr";
}
set_error_handler("customError");
echo $undefinedVariable;

?>