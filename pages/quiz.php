<!DOCTYPE html>
<?php
  session_start();
?>

<html>
  <head>
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    <meta charset = "utf-8">
    <title>Teste Auto</title>
    <!--link rel = "shortcut icon" href = "/assets/favicon.ico"-->
    <link rel = "stylesheet" href = "../css/quiz.css">
    <link rel="icon" type="image/x-icon" href="../css/favicon.ico">
  </head>
  <body>
    <div class = "container">
      <div class = "top__buttons">
        <button type = "button" class = "button__back" onClick="javascript:location.href='home.php'">Înapoi</button>
      </div>
      <h1 class = "page__title" id = "questionNumber"></h1>
      <img src="data:," alt="Quiz image" id = "questionImage" class = "image__quiz hidden">
      <div class = "text__question" id = "questionText"></div>
      <button type = "button" class = "button__answer hidden" id = "buttonA">A.</button>
      <button type = "button" class = "button__answer hidden" id = "buttonB">B.</button>
      <button type = "button" class = "button__answer hidden" id = "buttonC">C.</button>
      <button type = "button" class = "button__submit hidden" id = "submitButton">Trimiteți răspunsul</button>
      <button type = "button" class = "button__next hidden" id = "nextButton">Următoarea întrebare</button>
    </div>
  </body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="../javascript/quiz.js"></script>
