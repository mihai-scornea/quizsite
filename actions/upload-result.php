<?php
  session_start();
  if(isset($_SESSION['id']) && isset($_POST['grade'])){
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');
    $statement = $connection->prepare("INSERT INTO testresults(user_id, grade) VALUES (?, ?)");
    $statement->bind_param("ss", $_SESSION['id'], $_POST['grade']);
    if($statement->execute()){
      $countStatement = $connection->prepare("SELECT COUNT(grade) as total FROM testresults WHERE user_id = ?");
      $countStatement->bind_param("s", $_SESSION['id']);
      $countStatement->execute();
      $result = $countStatement->get_result();
      $resultsNumber = $result->fetch_assoc();
      if($resultsNumber['total']>10){
        $deleteStatement = $connection->prepare("DELETE FROM testresults WHERE user_id = ? ORDER BY id ASC LIMIT 1");
        $deleteStatement->bind_param("s", $_SESSION['id']);
        if($deleteStatement->execute()){
          exit("success");
        }else{
          exit("failure");
        }
      }
    }else{
      exit("failure");
    }
}else{
  exit("failure");
}
?>
