<?php
  session_start();
  if(isset($_SESSION['id'])){
    exit('true');
  }else{
    exit('false');
  }
?>
