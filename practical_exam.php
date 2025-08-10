<?php
$array1 = array(
                array("id" => 1, "name" => "Ashish"),
                array("id" => 2, "name" => "Tejas"),
                array("id" => 3, "name" => "Aditya"));
$array2 = array(
                array("id" => 1, "name" => "Ashish"),
                array("id" => 3, "name" => "Aditya"));
function array_diff($array1, $array2) 
{
 $diff = array();
 foreach ($array1 as $value) 
 {
 if (!in_array($value, $array2)) 
 {
 $diff[] = $value;
}
}
 return $diff; 
}
$result = array_diff($array1, $array2);
print_r($result);
?>