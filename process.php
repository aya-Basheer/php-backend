<?php
declare(strict_types=1);
//check  if form submit by post
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']??";
    $color = $_POST ['color']??"

    //store data in session to pass it after redirect
    session_start();
    $_SESSION['name']= $name;
   
    $_SESSION['color']= $color;
    

    //redirict after post  for prevent duplicate subbmition
    //make sure  the result page is accessed via GET
    header('Location:result.php',true,303);
    exit;
}
else {
    //if accesed without POST, redirect to form
    header('Location:form.php',true,302);
    exit;
}