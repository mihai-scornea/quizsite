<?php
  session_start();
  if(!isset($_SESSION['id'])){
    header('Location: home.php');
  }

  if(isset($_POST['change_password'])){
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');

    $oldPassword = $_POST['oldPasswordPHP'];
    $newPassword = $_POST['newPasswordPHP'];
    $repeatNewPassword = $_POST['repeatNewPasswordPHP'];

    $statement = $connection->prepare("SELECT password FROM users WHERE id = ?");
    $statement->bind_param("s", $_SESSION['id']);
    $statement->execute();
    $result = $statement->get_result();
    if(mysqli_num_rows($result) > 0 && $newPassword == $repeatNewPassword){
    $user = $result -> fetch_assoc();
      //IF LOGIN IS SUCCESSFUL
      if(password_verify($oldPassword, $user['password'])){
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $changePasswordStatement = $connection -> prepare("UPDATE users SET password = ? WHERE id = ?");
        $changePasswordStatement -> bind_param("ss", $newPasswordHash, $_SESSION['id']);

        if($changePasswordStatement->execute() == 1){
          exit("success");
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
    <title>Schimbare parolă</title>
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
      <form class = "form" method = "post" action = "change_password.php" id = "changePassword-form">
        <h1 class = "form__title">Schimbare parolă</h1>
        <div class = "form__message form__message--error form--hidden" id = "changePasswordMessage"></div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "oldPassword" placeholder="Parolă veche">
          <div class = "form__input-error-message form--hidden" id = "oldPasswordError">Câmpul parolă nu poate fi gol</div>
        </div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "newPassword" placeholder="Parolă nouă">
          <div class = "form__input-error-message form--hidden" id = "newPasswordError">Parola trebuie să aibă între 10 și 16 caractere.</div>
        </div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "repeatNewPassword" placeholder="Repetați parola nouă">
          <div class = "form__input-error-message form--hidden" id = "repeatNewPasswordError">Cele două parole nu se potrivesc.</div>
        </div>
        <div class = "form__input-group">
          <input type = "button" class = "form__button" value = "Schimbare parolă" id = "changePassword">
        </div>
      </form>
      <!--sign up form-->
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src = "../javascript/change-password.js"></script>

  </body>
</html>
