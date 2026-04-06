$(document).ready(function(){
  console.log('Page ready');

function toggleForm(){
  $('form').animate({height: "toggle", opacity: "toggle"}, "slow")
  $("#loginUsername").removeClass("form__input--error");
  $("#loginUsernameError").addClass("form--hidden");
  $("#loginPassword").removeClass("form__input--error");
  $("#loginPasswordError").addClass("form--hidden");
  $("#loginMessage").addClass("form--hidden");
  $("#loginMessage").addClass("form--hidden");
  $("#signupUsernameError").addClass("form--hidden");
  $("#signupPasswordError").addClass("form--hidden");
  $("#signupRepeatPasswordError").addClass("form--hidden");
  $("#signupMessage").addClass("form--hidden");
}

  //change signup to login
  $('#linkLogin').on('click', function(){
    toggleForm();
  })
  $('#linkSignup').on('click', function(){
    toggleForm();
  })

  //LOGIN FIELDS ERRORS

  $('#loginUsername').on('focusout', function(){
    if($("#loginUsername").val() == ""){
      $("#loginUsername").addClass("form__input--error");
      $("#loginUsernameError").removeClass("form--hidden");
    }
  });

  $('#loginUsername').on('focus', function(){
    $("#loginUsername").removeClass("form__input--error");
    $("#loginUsernameError").addClass("form--hidden");
  });

  $('#loginPassword').on('focusout', function(){
    if($("#loginPassword").val() == ""){
      $("#loginPassword").addClass("form__input--error");
      $("#loginPasswordError").removeClass("form--hidden");
    }
  });

  $('#loginPassword').on('focus', function(){
    $("#loginPassword").removeClass("form__input--error");
    $("#loginPasswordError").addClass("form--hidden");
  });


  //SIGNUP FIELD ERRORS
  $('#signupUsername').on('focusout', function(){
    if($("#signupUsername").val().length < 6 || $("#signupUsername").val().length > 30){
      $("#signupUsername").addClass("form__input--error");
      $("#signupUsernameError").removeClass("form--hidden");
      $("#signupUsernameError").text("Numele de utilizator trebuie să aibă între 6 și 30 de caractere.");
    }else{
      $.ajax({
        url: 'register-login.php',
        method: 'POST',
        data:{
          usernameCheck: 1,
          usernamePHP: $("#signupUsername").val(),
        },
        success: function(response){
          console.log(response);
          if(response == "failed"){
            console.log("Username already taken");
            $("#signupUsername").addClass("form__input--error");
            $("#signupUsernameError").removeClass("form--hidden");
            $("#signupUsernameError").text("Acest nume de utilizator este deja luat. Vă rugăm, încercați altul.");
          }else{
            console.log("Username available");
          }
        },
        dataType: 'text'
      });
    }
  });

  $('#signupUsername').on('focus', function(){
    $("#signupUsername").removeClass("form__input--error");
    $("#signupUsernameError").addClass("form--hidden");
  });

  $('#signupPassword').on('focusout', function(){
    if($("#signupPassword").val().length < 10 || $("#signupPassword").val().length > 16){
      $("#signupPassword").addClass("form__input--error");
      $("#signupPasswordError").removeClass("form--hidden");
    }
  });

  $('#signupPassword').on('focus', function(){
    $("#signupPassword").removeClass("form__input--error");
    $("#signupPasswordError").addClass("form--hidden");
  });

  $('#signupRepeatPassword').on('focusout', function(){
    if($("#signupRepeatPassword").val() != $("#signupPassword").val()){
      $("#signupRepeatPassword").addClass("form__input--error");
      $("#signupRepeatPasswordError").removeClass("form--hidden");
    }
  });

  $('#signupRepeatPassword').on('focus', function(){
    $("#signupRepeatPassword").removeClass("form__input--error");
    $("#signupRepeatPasswordError").addClass("form--hidden");
  });
  //LOGIN FUNCTION
  $("#login").on('click', function(){
    var loginUsername = $("#loginUsername").val();
    var loginPassword = $("#loginPassword").val();
    //console.log(loginUsername);
    //console.log(loginPassword);

    $.ajax({
      url: 'register-login.php',
      method: 'POST',
      data:{
        login: 1,
        usernamePHP: loginUsername,
        passwordPHP: loginPassword,
      },
      success: function(response){
        //console.log(response);
        if(response == "failed"){
          console.log("failed login");
          $("#loginMessage").removeClass("form__message--error form__message-success form--hidden");
          $("#loginMessage").addClass("form__message--error");
          $("#loginMessage").text("Numele de utilizator sau parola sunt incorecte.");
        }else{
          console.log("success login");
          $("#loginMessage").removeClass("form__message--error form__message-success form--hidden");
          $("#loginMessage").addClass("form__message--success");
          $("#loginMessage").text("Logarea a avut succes! Se redirectionează...");
          window.location.replace("home.php");
        }
      },
      dataType: 'text'
    });

  });
  //SIGNUP FUNCTION
  $("#signup").on('click', function(){
    var signupUsername = $("#signupUsername").val();
    var signupPassword = $("#signupPassword").val();
    var signupRepeatPassword = $("#signupRepeatPassword").val();
    //console.log(signupUsername);
    //console.log(signupPassword);
    //console.log(signupRepeatPassword);


    $.ajax({
      url: 'register-login.php',
      method: 'POST',
      data:{
        signup: 1,
        usernamePHP: signupUsername,
        passwordPHP: signupPassword,
        repeatPasswordPHP: signupRepeatPassword
      },
      success: function(response){
        console.log(response);
        if(response == "success"){
          console.log("Signup successful");
          $("#signupMessage").removeClass("form__message--error form__message-success form--hidden");
          $("#signupMessage").addClass("form__message--success");
          $("#signupMessage").text("Crearea unui cont a fost realizată cu succes! Vă puteți loga!");
          $("#loginMessage").removeClass("form__message--error form__message-success form--hidden");
          toggleForm();
          $("#loginMessage").removeClass("form--hidden");
          $("#loginMessage").addClass("form__message--success");
          $("#loginMessage").text("Crearea unui cont a fost realizată cu succes! Vă puteți loga!");

        }else if(response == "database error"){
            $("#signupMessage").removeClass("form__message--error form__message-success form--hidden");
            $("#signupMessage").addClass("form__message--error");
            $("#signupMessage").text("Eroare de bază de date. Vă rugăm, încercați mai târziu.");
          }else{
            var errorMessage = "";
            console.log("Signup failed!");
            if(response.includes("usernameerr")){
              console.log("The username is not valid.");
            }
            if(response.includes("passworderr")){
              console.log("The password is not valid.");
            }
            if(response.includes("passwordmatcherr")){
              console.log("The two passwords do not match.");
            }
            if(response.includes("usernametakenerr")){
              console.log("The username is already taken.");
            }

            $("#signupMessage").removeClass("form__message--error form__message-success form--hidden");
            $("#signupMessage").addClass("form__message--error");
            $("#signupMessage").text("Nu s-a putut realiza crearea contului. Verificați datele și încercați din nou.");
          }
      },
      dataType: 'text'
    });
  });
});
