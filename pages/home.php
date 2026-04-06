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
    <link rel = "stylesheet" href = "../css/mainsite.css">
    <link rel="icon" type="image/x-icon" href="../css/favicon.ico">
  </head>
  <body>
    <div class = "container">
      <div class = "account__info">
        <?php
          if(isset($_SESSION['id'])){
            echo '<button type = "button" class = "button__logout" onClick="javascript:location.href=\'../actions/logout.php\'">Deconectare</button>';
            echo '<button type = "button" class = "button__delete_account" onClick="javascript:location.href=\'delete-account.php\'">Ștergere cont</button>';
            echo '<button type = "button" class = "button__change_password" onClick="javascript:location.href=\'change-password.php\'">Schimbați Parola</button>';
            echo '<span class = "account__info__text">Sunteți logat ca și '.$_SESSION['username'].'</span>';
          }else{
            echo '<button type = "button" class = "button__signup" onClick="javascript:location.href=\'register-login.php?action=signup\'">Creați un cont</button>';
            echo '<button type = "button" class = "button__login" onClick="javascript:location.href=\'register-login.php\'">Logați-vă</button>';
            echo '<span class = "account__info__text">Nu sunteți logat.</span>';
          }
        ?>
      </div>
      <h1 class = "page__title">Chestionare auto DRPCIV</h1>
      <?php
        if(!isset($_SESSION['id'])){
          echo '<div class = "graph__text">Pentru a vă salva ultimele 10 rezultate și a le vizualiza pe un grafic, vă rugăm să vă logați sau să faceți un cont.</div>';
        }
      ?>
      <?php
      if(isset($_SESSION['id'])){
        echo '<canvas id="myChart" class="hidden"></canvas>';
      }
      ?>
      <button type = "button" class = "button__start_quiz" onClick="javascript:location.href='quiz.php'">Faceți un test!</button>

    </div>
  </body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../javascript/grades-chart.js"></script>
