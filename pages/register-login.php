<?php
  session_start();
  if(isset($_SESSION['id'])){
    header('Location: home.php');
  }
  //LOGIN BACKEND
  if(isset($_POST['login'])){
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');

    $username = $_POST['usernamePHP'];
    $password = $_POST['passwordPHP'];

    $statement = $connection->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $statement->bind_param("s", $username);
    $statement->execute();
    $result = $statement->get_result();
    if(mysqli_num_rows($result) > 0){
    $user = $result -> fetch_assoc();
      //IF LOGIN IS SUCCESSFUL
      if(password_verify($password, $user['password'])){
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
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

  //SIGNUP BACKEND
  if(isset($_POST['signup'])){
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');

    $username = $_POST['usernamePHP'];
    $password = $_POST['passwordPHP'];
    $repeatPassword = $_POST['repeatPasswordPHP'];

    $usernameOK = 1;
    $passwordOK = 1;
    $passwordsMatch = 1;
    $usernameAvailable = 1;


    $errorMessage = "";
    //if username is ok
    if(strlen($username) > 30 || strlen($username) < 6){
      $usernameOK = 0;
      $errorMessage = $errorMessage."usernameerr ";
    }

    //if password is ok
    if(strlen($password) > 16 || strlen($password) < 10){
      $passwordOK = 0;
      $errorMessage = $errorMessage."passworderr ";
    }

    if($password != $repeatPassword){
      $passwordsMatch = 0;
      $errorMessage = $errorMessage."passwordmatcherr ";
    }

    $statement = $connection->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $statement->bind_param("s", $username);
    $statement->execute();
    $result = $statement->get_result();
    if(mysqli_num_rows($result) > 0){
      $usernameAvailable = 0;
      $errorMessage = $errorMessage."usernametakenerr ";
    }

    //IF SIGNUP IS SUCCESSFUL
    if($usernameOK == 1 && $passwordOK == 1 && $passwordsMatch == 1 && $usernameAvailable == 1){
      $statement = $connection->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
      $encryptedPassword = password_hash($password, PASSWORD_DEFAULT);
      $statement->bind_param("ss", $username, $encryptedPassword);
      if($statement->execute()){
        exit("success");
      }
      else{
        exit("database error");
      }
    }
    else{
      exit($errorMessage);
    }
  }

  //CHECK USERNAME BACKEND
  if(isset($_POST['usernameCheck'])){
    $username = $_POST['usernamePHP'];
    $connection = new mysqli('localhost', 'root', '', 'quizdatabase');
    $statement = $connection->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $statement->bind_param("s", $username);
    $statement->execute();
    $result = $statement->get_result();
    if(mysqli_num_rows($result) > 0){
      exit("failed");
    }else{
      exit("success");
    }
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    <meta charset = "utf-8">
    <title>Inregistrare</title>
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
      <form class = "form<?php if(isset($_GET['action'])) echo " form--hidden";?>" method = "post" action = "register-login.php" id = "login-form">
        <h1 class = "form__title">Login</h1>
        <div class = "form__message form__message--error form--hidden" id = "loginMessage"></div>
        <div class = "form__input-group">
          <input type = "text" class = "form__input" id = "loginUsername" placeholder="Nume utilizator">
          <div class = "form__input-error-message form--hidden" id = "loginUsernameError">Câmpul nume de utilizator nu poate fi gol.</div>
        </div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "loginPassword" placeholder="Parolă">
          <div class = "form__input-error-message form--hidden" id = "loginPasswordError">Câmpul parolă nu poate fi gol</div>
        </div>
        <div class = "form__input-group">
          <input type = "button" class = "form__button" value = "Log In" id = "login">
        </div>
        <p class = "form__text">
          <a class = "form__link" id = "linkSignup">Nu aveți cont? Creați-vă un cont!</a>
        </p>
      </form>
      <!--sign up form-->
      <form class = "form<?php if(!isset($_GET['action'])) echo " form--hidden";?>" method = "post" action = "register-login.php" id = "signup-form">
        <h1 class = "form__title">Creați un cont</h1>
        <div class = "form__message form__message--error form--hidden" id = "signupMessage">Eroare la crearea contului. Verificați datele și încercați din nou.</div>
        <div class = "form__input-group">
          <input type = "text" class = "form__input" id = "signupUsername" placeholder="Nume utilizator">
          <div class = "form__input-error-message form--hidden" id = "signupUsernameError">Numele de utilizator trebuie să aibă între 6 și 30 de caractere.</div>
        </div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "signupPassword" placeholder="Parolă">
          <div class = "form__input-error-message form--hidden" id = "signupPasswordError">Parola trebuie să aibă între 10 și 16 caractere.</div>
        </div>
        <div class = "form__input-group">
          <input type = "password" class = "form__input" id = "signupRepeatPassword" placeholder="Repetați parola">
          <div class = "form__input-error-message form--hidden" id = "signupRepeatPasswordError">Cele două parole nu se potrivesc.</div>
        </div>
        <div class = "form__input-group">
          <input type = "button" class = "form__button" value = "Sign Up" id = "signup">
        </div>
        <p class = "form__text">
          <a class = "form__link" id = "linkLogin">Aveți deja cont? Logați-vă!</a>
        </p>
      </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src = "../javascript/register-login.js"></script>

  </body>
</html>
