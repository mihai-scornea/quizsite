
$('#password').on('focusout', function(){
  if($("#password").val() == ""){
    $("#password").addClass("form__input--error");
    $("#passwordError").removeClass("form--hidden");
  }
});

$('#password').on('focus', function(){
  $("#password").removeClass("form__input--error");
  $("#passwordError").addClass("form--hidden");
});


$("#deleteAccount").on('click', function(){
  var password = $("#password").val();
  //console.log(loginUsername);
  //console.log(loginPassword);

  $.ajax({
    url: 'delete-account.php',
    method: 'POST',
    data:{
      delete_account: 1,
      passwordPHP: password,
    },
    success: function(response){
      console.log(response);
      if(response == "success"){
        console.log("Account deleted successfully!");
        $("#deleteAccountMessage").removeClass("form__message--error form__message-success form--hidden");
        $("#deleteAccountMessage").addClass("form__message--success");
        $("#deleteAccountMessage").text("Contul a fost șters cu succes! Se redirectionează...");
        window.location.replace("home.php");
      }else if(response == "failed"){
        console.log("Account deletion failed.");
        $("#deleteAccountMessage").removeClass("form__message--error form__message-success form--hidden");
        $("#deleteAccountMessage").addClass("form__message--error");
        $("#deleteAccountMessage").text("Nu s-a putut șterge contul. Rescrieți parola și încercați din nou.");
      }
    },
    dataType: 'text'
  });

});
