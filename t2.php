<?php
echo"============================================== #2.<br>";
function x($x,$y){
    echo $x * $y."<br>";
    echo $x % $y;
}

$x=4;
$y =8;
x($x,$y);

echo"<br>============================================== #3.<br>";
function arr($a){
$s=0;
foreach($a as $n){
    $s=$s+$n;
}
       
echo $s;

}
$n=array(1,2,3,4,5);
arr($n);


echo"<br>============================================== #4.<br>";
$f=0;
$films=array("Fast","Predestination","Persuit","Prestige"); 
$keyword="avatar"; 
foreach($films as $film){
     if($film==$keyword){
   $f=true;
        break;}
}
if($f){
    echo "yes";

}else
{
    echo "no";
}
echo"<br>============================================== #5.<br>";
$arr = array(3,1,8,4,2);
sort($arr);
foreach($arr as $sorted){
    echo $sorted." ";
}
echo"<br>============================================== #6.<br>";
$tests=array(5,4,9,3,1,7,5,8,6); 
$s=0;
foreach($tests as $test){
    if($test>$s){
     $s=$test;
    }
}
echo $s;
echo"<br>============================================== #7.<br>";

$films=array("avatar","Prestige","avatar","Prestige"); 
$keyword="avatar"; 
$count=0;
foreach($films as $film){
    if($film==$keyword){
        $count++;
    }
}
echo $count;

echo"<br>============================================== #8.<br>";

$x=5;
echo bin2hex(random_bytes($x));
echo"<br>============================================== #9.<br>";

$tests=array(1,"tariq",1.5,true,7,'s',false); 
foreach ($tests as $test )
    
         if (is_bool($test)) {
        echo ($test ? "Yes" : "NO") . "<br>";
    } else {
        echo $test . "<br>";
    }
    echo"<br>============================================== #10.<br>";
    
    $tests=array(6,4,9,3,12,8,7); 
    sort($tests);
    foreach ($tests as $test){
        echo $test." ";
}

    echo"<br>============================================== #11.<br>";

$arr1=array('a','b','c','d'); 
$arr2=array('c','d','e','f');

$s = array();

foreach($arr1 as $x){
    foreach($arr2 as $y){
        if($x==$y){
           $s[] =$x;
        

        }
    }
}
echo implode ("-",$s);
    



?>