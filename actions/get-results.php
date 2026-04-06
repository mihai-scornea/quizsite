<?php
  session_start();
  if(isset($_SESSION['id'])){
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');
    $statement = $connection->prepare("SELECT id, grade FROM testresults WHERE user_id = ? ORDER BY id");
    $statement->bind_param("s", $_SESSION['id']);
    $statement->execute();
    $result = $statement->get_result();
    if(mysqli_num_rows($result) > 0){
      $grades = array();
      $index = 0;
      while($row = $result->fetch_assoc()){
        $grades[$index++] = $row['grade'];
      }
      exit(json_encode($grades));
    }else{
      exit("null");
    }
  }else{
    exit("failure");
  }
?>
