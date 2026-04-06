$.ajax({
  url: '../actions/get-questions.php',
  success: function(response){
    //console.log(response);
    if(response != "failure"){
      function nextQuestion(){
        $("#buttonA").removeClass("button__answer button__answer-selected button__answer-wrong button__answer-correct");
        $("#buttonB").removeClass("button__answer button__answer-selected button__answer-wrong button__answer-correct");
        $("#buttonC").removeClass("button__answer button__answer-selected button__answer-wrong button__answer-correct");
        $("#buttonA").addClass("button__answer");
        $("#buttonB").addClass("button__answer");
        $("#buttonC").addClass("button__answer");

        $("#questionNumber").text("Întrebarea " + (currentQuestion+1) + " din "+questions.length+":");
        if(questions[currentQuestion]['image'] != ""){
          $("#questionImage").removeClass("hidden");
          $("#questionImage").attr("src", "../resources/pictures/" + questions[currentQuestion]['image']);
        }else{
          $("#questionImage").addClass("hidden");
        }
        $("#questionText").text(questions[currentQuestion]['question']);
        $("#buttonA").text("A. "+questions[currentQuestion]['A'][0]);
        $("#buttonB").text("B. "+questions[currentQuestion]['B'][0]);
        $("#buttonC").text("C. "+questions[currentQuestion]['C'][0]);
      }

      questions = JSON.parse(response);
      console.log(questions);
      console.log(questions.length);
      var submitted = 0;
      var correctQuestions = 0;
      var currentQuestion = 0;
      var selectedA = false;
      var selectedB = false;
      var selectedC = false;
      $("#buttonA").removeClass("hidden");
      $("#buttonB").removeClass("hidden");
      $("#buttonC").removeClass("hidden");
      $("#submitButton").removeClass("hidden");
      nextQuestion();

      $("#buttonA").on('click', function(){
        if(submitted == 0){
          if($("#buttonA").hasClass("button__answer")){
            $("#buttonA").removeClass("button__answer");
            $("#buttonA").addClass("button__answer-selected");
            selectedA = true;
          }else{
            $("#buttonA").removeClass("button__answer-selected");
            $("#buttonA").addClass("button__answer");
            selectedA = false;
          }
        }
      });

      $("#buttonB").on('click', function(){
        if(submitted == 0){
          if($("#buttonB").hasClass("button__answer")){
            $("#buttonB").removeClass("button__answer");
            $("#buttonB").addClass("button__answer-selected");
            selectedB = true;
          }else{
            $("#buttonB").removeClass("button__answer-selected");
            $("#buttonB").addClass("button__answer");
            selectedB = false;
          }
        }
      });

      $("#buttonC").on('click', function(){
        if(submitted == 0){
          if($("#buttonC").hasClass("button__answer")){
            $("#buttonC").removeClass("button__answer");
            $("#buttonC").addClass("button__answer-selected");
            selectedC = true;
          }else{
            $("#buttonC").removeClass("button__answer-selected");
            $("#buttonC").addClass("button__answer");
            selectedC = false;
          }
        }
      });

      $("#submitButton").on('click', function(){
        submitted = 1;
        if(selectedA == questions[currentQuestion]['A'][1] && selectedB == questions[currentQuestion]['B'][1] && selectedC == questions[currentQuestion]['C'][1]){
          correctQuestions++;
        }


        $("#buttonA").removeClass("button__answer button__answer-selected");
        $("#buttonB").removeClass("button__answer button__answer-selected");
        $("#buttonC").removeClass("button__answer button__answer-selected");

        if(questions[currentQuestion]['A'][1]){
          $("#buttonA").addClass("button__answer-correct");
        }else if(selectedA){
          $("#buttonA").addClass("button__answer-wrong");
        }else{
          $("#buttonA").addClass("button__answer");
        }

        if(questions[currentQuestion]['B'][1]){
          $("#buttonB").addClass("button__answer-correct");
        }else if(selectedB){
          $("#buttonB").addClass("button__answer-wrong");
        }else{
          $("#buttonB").addClass("button__answer");
        }

        if(questions[currentQuestion]['C'][1]){
          $("#buttonC").addClass("button__answer-correct");
        }else if(selectedC){
          $("#buttonC").addClass("button__answer-wrong");
        }else{
          $("#buttonC").addClass("button__answer");
        }

        $("#submitButton").addClass("hidden");
        $("#nextButton").removeClass("hidden");

        if(currentQuestion == questions.length-1){
          $(nextButton).text("Vedeți rezultatul");
        }
      });

      $("#nextButton").on('click', function(){
        submitted = 0;
        selectedA = false;
        selectedB = false;
        selectedC = false;
        currentQuestion++;
        if(currentQuestion < questions.length){
          nextQuestion();
          $("#nextButton").addClass("hidden");
          $("#submitButton").removeClass("hidden");
        }else{
          $("#buttonA").addClass("hidden");
          $("#buttonB").addClass("hidden");
          $("#buttonC").addClass("hidden");
          $("#submitButton").addClass("hidden");
          $("#nextButton").addClass("hidden");
          $("#questionText").addClass("hidden");
          $("#questionImage").addClass("hidden");
          $("#questionNumber").text("Ați răspuns corect la "+correctQuestions+ " din "+ questions.length + " întrebări.");


          $.ajax({
            url: '../actions/upload-result.php',
            method: 'POST',
            data:{
              grade: correctQuestions,
            },
            success: function(response){
              console.log(response);
            },
            dataType: 'text'
          });
        }
      });
    }else{
      $('#questionNumber').text("A apărut o eroare. Vă rugăm, contactați operatorul de sistem.");
    }
  },
  dataType: 'text'
});
