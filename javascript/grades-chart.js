$.ajax({
  url: '../actions/get-results.php',
  success: function(response){
    console.log(response);
    var grades;

    if(response =="failure"){
      console.log("Not logged in. Not displaying chart.")
    }
    else{
      if(response == "null"){
        grades = null;
      }else{
        grades = JSON.parse(response);
      }

      console.log(grades);

      const data = {
        labels: [1,2,3,4,5,6,7,8,9,10],
        datasets: [{
          label: 'Rezultatele ultimelor 10 teste',
          backgroundColor: 'rgb(0, 149, 121)',
          borderColor: 'rgb(0, 149, 121)',
          data: grades,
        }]
      };

      const config = {
        type: 'line',
        data: data,
        options: {
          scales: {
            y: {
                  beginAtZero: true,   // minimum value will be 0.
                  max: 26
            }
          }
        }
      };

      const myChart = new Chart(
      document.getElementById('myChart'),
      config
      );
    }
  },
  dataType: 'text'
});
