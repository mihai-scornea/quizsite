

$('#oldPassword').on('focusout', function(){
  if($("#oldPassword").val() == ""){
    $("#oldPassword").addClass("form__input--error");
    $("#oldPasswordError").removeClass("form--hidden");
  }
});

$('#oldPassword').on('focus', function(){
  $("#oldPassword").removeClass("form__input--error");
  $("#oldPasswordError").addClass("form--hidden");
});


$('#newPassword').on('focusout', function(){
  if($("#newPassword").val().length < 10 || $("#newPassword").val().length > 16){
    $("#newPassword").addClass("form__input--error");
    $("#newPasswordError").removeClass("form--hidden");
  }
});

$('#newPassword').on('focus', function(){
  $("#newPassword").removeClass("form__input--error");
  $("#newPasswordError").addClass("form--hidden");
});

$('#repeatNewPassword').on('focusout', function(){
  if($("#repeatNewPassword").val() != $("#newPassword").val()){
    $("#repeatNewPassword").addClass("form__input--error");
    $("#repeatNewPasswordError").removeClass("form--hidden");
  }
});

$('#repeatNewPassword').on('focus', function(){
  $("#repeatNewPassword").removeClass("form__input--error");
  $("#repeatNewPasswordError").addClass("form--hidden");
});


$("#changePassword").on('click', function(){
  var oldPassword = $("#oldPassword").val();
  var newPassword = $("#newPassword").val();
  var repeatNewPassword = $("#repeatNewPassword").val();
  //console.log(loginUsername);
  //console.log(loginPassword);

  $.ajax({
    url: 'change-password.php',
    method: 'POST',
    data:{
      change_password: 1,
      oldPasswordPHP: oldPassword,
      newPasswordPHP: newPassword,
      repeatNewPasswordPHP: repeatNewPassword,
    },
    success: function(response){
      console.log(response);
      if(response == "success"){
        console.log("password change success");
        $("#changePasswordMessage").removeClass("form__message--error form__message-success form--hidden");
        $("#changePasswordMessage").addClass("form__message--success");
        $("#changePasswordMessage").text("Schimbarea parolei a luat loc cu succes! Se redirectionează...");
        window.location.replace("home.php");
      }else if(response == "failed"){
        console.log("password change failed");
        $("#changePasswordMessage").removeClass("form__message--error form__message-success form--hidden");
        $("#changePasswordMessage").addClass("form__message--error");
        $("#changePasswordMessage").text("Nu s-a putut schimba parola. Verificați datele și încercați din nou.");
      }
    },
    dataType: 'text'
  });

});
