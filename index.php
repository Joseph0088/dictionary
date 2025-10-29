<!Doctype html>
<html lang="en">
       <head>
           <meta charset='UTF-8'/>
           <meta name='viewport' content='width=device-width, initial-scale=1.0'/>
           <meta  name='keyboard' content='html,css, javascript'/>
           <met descrition='Bembe-Englsh Traslation dictionary' content='Translation'/>
           <met author = 'author' content='Elite leaners Academy' />
           <meta http-equiv='refresh' content='30' />
           <title> Dictionary </title>
           <link rel='stylesheet' href='https://elitelearnersacademy.com/CSS/bootstrap.min.css' type='text/css'>

           <style>
                 .hidden{
                       display:hide;
                  }
           </style>
           <body>
<div class='container'>
                  <div class="col-md-7 col-lg-8">
                      <form action='main.php' method='POST'>
                             <label for='search' style='text-align:center;'>Elite Dictionary</label>
                             <input class="form-control" type='search' name='search' id='search' placeholder='search'/>
                             <input class='submit' id='submit'  type='submit' style='display:inline;'>
                             <div class='sjks'>
                                    <?php 
                                        echo $result;
                                    ?>
                             </div>
                      </form>
                  </div>
</div>
           </body>
            <script src='https://eliteleanersacadey.com/JS/bootstrap.bundle.min.js'></script>
       </head>
</html>

