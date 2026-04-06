<?php
  if(file_exists("../resources/questions.json")){
    $jsonStr = file_get_contents("../resources/questions.json");
    $json = json_decode($jsonStr, true);


    $randomKeys = array_rand($json, 26);
    $randomQuestions;
    foreach($randomKeys as $randomKey){
      $randomQuestions[] = $json[$randomKey];
    }

    exit(json_encode($randomQuestions));
  }else{
    exit("failure");
  }
?>
