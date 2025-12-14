<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- mon css  -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">


    <!-- css bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">


    <!-- javascript library -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <!-- another library -->
    
    <script type="text/javascript" src="https://cdn.rawgit.com/igorlino/elevatezoom-plus/1.1.6/src/jquery.ez-plus.js"></script>

    <!-- font google -->

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans+Condensed:wght@300&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans+Condensed:wght@300&display=swap" rel="stylesheet">

    <title>Noor</title>
    <style>

        a:hover{
        
            text-decoration: none;
        }

  </style>

</head>


<body class="allbody">
        <div class="container-fluid">
            <!-- header -->
            <div class="row pt-4" style="background-color:black" id="myheader">
                <!-- logo -->
                <div class="col-sm-3 ml-4 mb-1 ">
                   <a href="list.php"> <img src="img/noorsansbg.png" alt="noor" width=140 height=80 class="logo"></a>
                </div>

                <!-- titre -->
                <div class="col-sm-4 ml-5 pt-4">
                  <p class="text-warning ml-5 " style="font-family: 'Great Vibes', cursive;font-size:xx-large">Exhibition of Styles</p> 
                </div>
                <!-- search -->
                <div class="col-sm-4 ml-1 p-0 mt-3">
                    <div class="row float-right">
                        <div class="form-group col-sm-8">
                            <input type="text" class="form-control " >
                        </div>
                        <div class="col-sm-4 pl-0">
                             <button type="submit" class="btn btn-warning "><img src="img/search.png" alt="" width=20 height=20></button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row py-3" id="menumobile" style="background-color:black" >
                
                <a href="#">
                    <img src="img/menu.png" alt="menu" width=60 height=50 class="float-left mr-5 mt-4" id="iconmenu">
                </a> 

                <a href="#">
                    <img src="img/noor6.png" alt="noor" width=140 height=80 class="text-center ml-3">
                </a>   
            
        </div>

        <div class="row bg-dark text-warning" id="menulist" >
            
            <div class="ml-5">
                <ul class="ulmob ml-5 pl-5 mt-3">
                    <a href="#"><li class="limob">Style femme</li></a> 
                    <hr class="bg-info " >
                    <a href="#"><li class="limob">Style homme</li></a> 
                    <hr class="bg-info">
                    <a href="#"><li class="limob">Accessoire</li></a> 
                    <hr class="bg-info ">

                    <a href="promotion.php"><li class="limob">Offres Specilaes</li></a> 
                   

                    
                </ul>
            </div>
           
        </div>

        

