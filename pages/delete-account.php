<?php
  session_start();
  if(!isset($_SESSION['id'])){
    header('Location: home.php');
  }

  if(isset($_POST['delete_account'])){
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');

    $password = $_POST['passwordPHP'];

    $statement = $connection->prepare("SELECT password FROM users WHERE id = ?");
    $statement->bind_param("s", $_SESSION['id']);
    $statement->execute();
    $result = $statement->get_result();
    if(mysqli_num_rows($result) > 0){
    $user = $result -> fetch_assoc();
      //IF LOGIN IS SUCCESSFUL
      if(password_verify($password, $user['password'])){
        $deleteResultsStatement = $connection->prepare("DELETE FROM testresults WHERE user_id = ?");
        $deleteResultsStatement->bind_param("s", $_SESSION['id']);

        if($deleteResultsStatement->execute()){
          $deleteAccountStatement = $connection -> prepare("DELETE FROM users WHERE id = ?");
          $deleteAccountStatement -> bind_param("i", $_SESSION['id']);

          if($deleteAccountStatement->execute()){
            session_destroy();
            exit("success");
          }else{
            exit("failure");
          }
        }else{
          exit("failed");
        }

        //header('Location: home.php');
        exit("success");
      }
      else{
        exit("failed");
      }
    }else{
      exit("failed");
    }
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    <meta charset = "utf-8">
    <title>Ștergere cont</title>
    <!--link rel = "shortcut icon" href = "/assets/favicon.ico"-->
    <link rel = "stylesheet" href = "../css/register-login.css">
    <link rel="icon" type="image/x-icon" href="../css/favicon.ico">
  </head>
  <body>
    <div class = "container">
      <button type = "button" class = "button__back" onClick="javascript:location.href='home.php'">Înapoi</button>
    </div>
    <div class = "container">
      <!--log in form-->
      <form class = "form" method = "post" action = "delete-account.php" id = "delete-account-form">
        <h1 class = "form__title">Ștergere cont</h1>
        <div class = "form__message form__message--error form--hidden" id = "deleteAccountMessage"></div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "password" placeholder="Parola dumneavoastră">
          <div class = "form__input-error-message form--hidden" id = "passwordError">Câmpul parolă nu poate fi gol</div>
        </div>
        <div class = "form__input-group">
          <input type = "button" class = "form__button" value = "Ștergere cont" id = "deleteAccount">
        </div>
      </form>
      <!--sign up form-->
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src = "../javascript/delete-account.js"></script>

  </body>
</html>
