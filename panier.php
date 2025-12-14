<?php

require 'index.php';

$pdo = connexion();
$commande=1;
$totale=0;

if(isset($_SESSION['id_client_noor']))
{
    
   $panier='Vous avez '. panier($pdo). ' dans votre panier.<br>';

   $id_client=$_SESSION['id_client_noor'];
//    echo $id_client;

//    if (isset($_GET['supprimer']))
//    {
//        $id=(int)$_GET['supprimer'];
//        $sql='DELETE FROM panier WHERE id=:id ';
//        $requete=$pdo->prepare($sql);
//        $resultat=$requete->execute(array(
       
//            'id'=>$id
   
   
//        ));

       
//    }     
    
            ?>

                <div class="alert alert-info font-weight-bold text-center my-2"><?= $panier; ?></div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Commande N</th>
                            <th scope="col">Reference</th>
                            <th scope="col">Photo</th>
                            <th scope="col">Nom article</th>
                            <th scope="col">Taille</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Prix</th>
                            <th scope="col">Supprimer</th>


                        </tr>
                    </thead>

                

                    <tbody>


                        <?php
                        $sql="SELECT *,sum(nombre) AS total FROM panier WHERE id_user=:id_user GROUP BY taille ORDER BY total";
                        $requete = $pdo->prepare($sql);
                        $requete->execute(array(
                            'id_user'=>$id_client
                            ));
                            
                        
                        while($donnees = $requete->fetch())
                            {
                            $id_article=$donnees['id_article'];
                            $taille=$donnees['taille'];
                            $nombre=$donnees['nombre'];
                            $nombretotal=$donnees['total'];
                        
                    
                            $sql2="SELECT * FROM article WHERE id=:id";
                            $requete2 = $pdo->prepare($sql2);
                            $requete2->execute(array(
                                'id'=>$id_article
                                ));

                            while($donnees2 = $requete2->fetch())
                                {
                                    $titre=$donnees2['titre'];
                                    $prix_unite=$donnees2['prix'];
                                    $reference=$donnees2['reference'];

                                    if($donnees2['promotion']==1)
                                    {
                                                            
                                    $prix= prixPromotion($donnees2);
                                    
                                    }
                                    
                                    else

                                    {

                                    $prix= $donnees2['prix'] ;

                                    }
                            
                                    ?>
                                    <tr>
                                        <th scope="row">
                                            <?= $commande; ?>
                                        </th>

                                        <td>
                                            <a href="detail.php?id=<?= $donnees2['id']?>">
                                                <?= $reference; ?>
                                            </a>
                                        </td>

                                        <td >
                                            <img src="upload/img/<?= $donnees2['photo1'];?>" width=50 height=50>
                                        </td>
                                
                                        <td >
                                            <?= $titre; ?>
                                        </td>
                                        
                                    
                                    
                                        <td >
                                            <?= $taille; ?>
                                        </td>


                                        <td>
                                            <?= $nombretotal; ?>
                                        </td>


                                        <td >
                                            <?= $prix.' €'; ?>
                                        </td>
                                        <td >
                                            <a onclick="return confirm('Supprimer cet article?!')" 
                                            href="article.php?supprimer=<?= $donnees2['id']?>">
                                            Supprimer 
                                            </a>
                                        </td>

                                    </tr>
                        <?php  
                        
                            $totale+=$nombretotal*$prix;
                            $commande++;      } 
                        } ?>
                       
                    </tbody>
                </table>
                <hr>

                <div class="font-weight-bold alert alert-success py-2">

                    <p class="text-center mx-5">Total à payer :  </p>
                     <p class="text-center mx-5">    <?= $totale.' €'; ?></p>
                </div>

                <button type="submit" class="btn btn-block btn-warning">Paiement </button>

                

         

<?php 
        
        }
        else 


        {
            echo '<p > Connectez vous pour acceder à votre panier .</p>' ;
        }





?>
</div>

<!-- End of page -->



<?php require 'footer.php' ; ?>


