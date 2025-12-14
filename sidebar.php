<?php
require 'function.php' ;
require 'header.php';
?>





        <div class="row mt-4">

            <!-- Colonne gauche commune -->

            <div class="col-3 col-sm-3 col-md-3 col-lg-3 col-xl-3 pb-5 mysidebar sidebar-sticky" style="background-color:black">


                <!-- connexion -->

                <div class="row py-4 pr-4 border-bottom border-warning ">
                    
                    <img src="img/login.png" alt="login" width=30 height=30 class="mx-2">

                            <?php 
                            
                            if (isset($_SESSION['pseudo_noor']) && $_SESSION['pseudo_noor'])
                        
                            {
                                $pseudo=$_SESSION['pseudo_noor'];
                                echo 'Vous etes connecté  '.$pseudo;
                                echo '<br>'.' <a href="deconnexion.php" class="ml-5 text-danger">Deconnexion</a>';
                            }
                            else 
                            {
                                ?>

                            <a href="connexion/connexion.php" style="color:white;">


                                 <?='Se connecter / Creer un compte'; } ?>
                              
                             </a>
                </div>

                <!-- acceuil -->

                <div class="row mt-3 pt-2 pb-2 px-5 pb-1 myrow">
                    <a href="#" class="text-white" >Acceuil</a>
                </div>

                <!-- stylefemme -->

                <div class="row mt-2 pb-2 pt-1 px-5 myrow" id="stylefemme">
                    <a href="femme.php" class="text-white" >Style femme</a>
                </div>

                <div class="row myrow" id="listfemme">
                    <ul class="ml-4" >
                        <?php 
                            foreach($femme as $f){
                                echo    '<li>
                                            <a href="sousfemme.php?sous_categorie='.$f.'" class="text-warning">'.
                                               $f.'
                                            </a>
                                        </li>';
                                }
                        ?>
                    </ul>
                </div>

                <!-- stylehomme -->

                <div class="row mt-2 pb-2 pt-1 px-5 myrow" id="stylehomme">
                    <a href="homme.php" class="text-white">Style homme</a>
                </div>

                <div class="row myrow" id="listhomme">
                    <ul class="ml-4" >

                        <?php 
                            foreach($homme as $h){
                                echo    '<li>
                                            <a href="soushomme.php?sous_categorie='.$h.'" class="text-warning">'.
                                               $h.'
                                            </a>
                                        </li>';
                                }
                        ?>


                    </ul>
                </div>

                <!-- Accessoire -->
                <div class="row mt-2 pb-2 pt-1 px-5 myrow" id="accessoire">
                    <a href="acc.php" class="text-white">Accessoire</a>
                </div>
                <div class="row myrow" id="listaccessoire">
                    <ul class="ml-4" >
                        <?php 
                            foreach($acc as $a){
                                echo    '<li>
                                            <a href="sousacc.php?sous_categorie='.$a.'" class="text-warning">'.
                                               $a.'
                                            </a>
                                        </li>';
                                }
                        ?>
                    </ul>
                </div>


                <hr class="bg-warning">

                <div class="row py-2 myrow">
                    <div class="col">
                        <a href="promotion.php" class="ml-4 text-white ">Offres Speciales</a>
                    </div>
                </div>
                <hr  class="bg-warning">
                <div class="row pb-3 ">
                    <div class="col-8 col-sm-8 col-md-8 col-lg-8 col-xl-8 mt-4 ">
                        <a href="panier.php" style="font-size:small" class="ml-4 text-white">
                        
                        
                        <?php 

                            $pdo = connexion();


                            if(isset($_SESSION['id_client_noor']))
                            {
                                
                                echo panier($pdo);

                            }
                            else {
                                echo ' Votre panier est vide ' ;
                            }

                        ?>
                        
                        
                        
                        
                        </a>
                    </div>
                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 text-center">
                        <img src="img/monpanier.png" alt="panier" width=50 height=50>
                    </div>
                </div>
                <div class="row text-warning pb-3">
                    <div class="col">
                        <a href="#" style="font-size:small" class="ml-4 text-white">Vos favoris</a>
                    </div>
                </div>
                <hr  class="bg-warning">

                <div class="row px-5 py-2 myrow" >
                    <a href="#" class="text-white" >A propos de nous</a>
                </div>
                <div class="row px-5 py-2 mt-1 myrow" >
                    <a href="#" class="text-white" >Contactez - nous</a>
                </div>
                <hr class="bg-warning mb-5">



                <div class="row">
                    <div class="col-3 col-sm-3 col-md-3 col-lg-3 col-xl-3"></div>
                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                        <a href="#"><img src="img/facebook.png" alt="facebook" width=30 height=30></a>
                    </div>
                    
                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                       <a href="#"> <img src="img/insta.png" alt="instagram" width=30 height=30></a>
                    </div>
                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 col-xl-4"></div>
                </div>
            </div>
            
            <!-- main in all pages -->
            <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-9 pl-5 ">
    


