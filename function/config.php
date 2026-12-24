<?php 
 
  // redirect function
  function redirect($page) {
    echo "<script>window.open('$page', '_self')</script>";
  }
  // massage function
  function msg($msg){
    echo "<script>alert('$msg')</script>";
  }
  function insert_data($connect, $table, $data){

 $cols = implode(",", array_keys($data));
    $values = implode("','", array_values($data));
    $query = "insert into $table ($cols) value ('$values')";
    $run = mysqli_query($connect, $query);
    if($run){
        msg("Data inserted successfully");
    }else{
        msg("Error inserting data");
    }
  }
  function calling_data($connect,$table){
        $query = mysqli_query($connect, "select * from $table");
        $data = [];
        while($row = mysqli_fetch_array($query)){
            $data[] = $row;
        }
        return $data;
    }

     function count_data($connect,$table){
        $query = mysqli_query($connect, "select * from $table");
        $count = mysqli_num_rows($query);
        return $count;
    }


  ?>
