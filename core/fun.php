<?php
define('base_url' , "http://localhost/REAL_STATE/agents/EstateAgency/");
function url($path = ""){
    return base_url.$path;
}
function direct($path= null){
    $loc= base_url . $path;
    echo "
    <script>
    window.location.replace('$loc')
    </script>
    
    ";

}
function filter($string ){
    $string= trim($string);
    $string= htmlspecialchars($string);
    $string= stripcslashes($string);
    $string= strip_tags($string);
    return $string;
   
}
function validate($string , $min =1 ,$max=255){
    $isbig = strlen($string) >= $min;
    $issmal = strlen($string)<=$max ;
    $isempty= empty($string);
    if(!$isempty && $isbig && $issmal){
        return false;
    }
    return true;
}
function number($number){
    return is_numeric($number);
}
function isemail($email){
    return filter_var($email , FILTER_VALIDATE_EMAIL);
}
function imgsize($image_size , $max_size){
    $max_size=($max_size * 1024)*1024;
    if($image_size > $max_size){
        return true;
    }
    return false;

}
function auth(){
    if(!isset($_SESSION['agent'])){
        direct('dashboard/login.php');
    }
}
?>