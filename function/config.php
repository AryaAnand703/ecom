<?php 
 
  // redirect function
  function redirect($page) {
    echo "<script>window.open('$page', '_self')</script>";
  }
  // massage function
  function msg($msg){
    echo "<script>alert('$msg')</script>";
  }


  ?>
