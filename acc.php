<?php

require 'index.php';

$pdo = connexion();






?>


    <div class="row font-weight-bold" style="font-family: 'Open Sans Condensed', sans-serif;">

        <?php 
                $sql="SELECT * FROM article where categorie='Acc_h' OR categorie='Acc_f'   ORDER BY date_creation DESC";
                $requete = $pdo->query($sql);
                
                while($donnees = $requete->fetch())
                { ?>

            <div class="card p-2 my-2 mx-2" style="width: 15rem;" >

                <div class="imageliste"  id="<?= $donnees['photo2']; ?>">   
                        <img src="upload/img/<?= $donnees['photo1']; ?>" class="card-img-top mt-3" alt="noor" width=150  height=300 class="p-5" id="<?= $donnees['photo1']; ?>"  >
                </div>    
                    
                <div class="card-body">
                    <a class="card-title text-dark" href="detail.php?id=<?= $donnees['id']?>"><?= $donnees['titre']?></a>
                    <hr>
                    <div class="row">
                        <div class="col-9">
                            <?php
                            
                            if($donnees['promotion']==1){
                            
                                promotion($donnees);
                            }
                            
                            else

                            {

                            echo $donnees['prix'].' €' ;

                            }
                            
                            ?>
                        </div>
                        <div class="col-3">
                            <a href="#" data-toggle="tooltip" data-placement="left" title="Ajouter aux favoris">
                                <img src="img/heart.png" alt="" width=20 height=20>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php           } ?>

    </div>
</div>   

<?php require 'footer.php' ?>

