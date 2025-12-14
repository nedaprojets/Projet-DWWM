<?php

require '../function.php';
require 'header2.php';
$pdo = connexion();

$pseudo="";

if(isset($_SESSION['pseudo_noor']) && $_SESSION['pseudo_noor'])
{
    $pseudo=($_SESSION['pseudo_noor']);
    echo'<div class="col-sm-4 my-5 text-warning p-5"> Vous etes connecté '.$pseudo.'</div>';

}

else

{




        $erreur = null;
        $succes = null;


        if(isset($_POST['submit']))
        {
            if(!empty($_POST['pseudo']) && !empty($_POST['mdp']))
            {
                $pseudo = htmlspecialchars($_POST['pseudo']);
                $mdp = htmlspecialchars($_POST['mdp']);

                // 1- recuperation de mdp de bdd pour copm

                $sql = 'SELECT mdp FROM users WHERE pseudo = :pseudo';
                $requete = $pdo->prepare($sql);
                $requete->execute(array(
                    'pseudo' => $pseudo
                ));

                $donnees = $requete->fetch();
                $mdp_bdd = $donnees['mdp'];

                // 2-comparaison des mdps

                if(password_verify($mdp, $mdp_bdd)) 
                {   
                    
                    // 3-recuperation de id-client pour enregistrer dans la session 

                    $sql2="SELECT * FROM users WHERE pseudo='$pseudo'";
                    $requete2 = $pdo->prepare($sql2);
                    $requete2->execute(array(
                        'pseudo'=>$pseudo
                        ));

                    $donnees2 = $requete2->fetch();

                    $id_client=$donnees2['id'];
                    $pseudoreal=$donnees2['pseudo'];
                    $ifadmin=$donnees2['is_admin'];

                    $_SESSION['is_admin_noor']=$ifadmin;
                    $_SESSION['id_client_noor']=$id_client;
                    $_SESSION['pseudo_noor']=$pseudoreal;


                    $succes='Vous etes Connecté, '.$pseudo.$ifadmin;

                    }

                // si les mdps pas pareils 
                else 
                {
                    $erreur = "Le 'nom utilisateur' ou 'le mot de pass'  ne sont pas corrects.";
                }
            //si ne pas remplir tous les champs
            }
            else 
            {
                $erreur = "Merci de remplir tous les champs.";
            }
        }
?>

<div class="col-sm-4 pt-5 font-weight-bold pl-5">


        <?php
        
        if($erreur)
        {
             echo $erreur;
        }

        if($succes)
        {

        echo $succes;
            if($_SESSION['is_admin_noor'] && $_SESSION['is_admin_noor']=1)
            {
                echo "<script>setTimeout(function(){ window.location.href= '../insertion.php';}, 2000);</script> "; 
            }

            else
            {
                echo "<script>setTimeout(function(){ window.location.href= '../list.php';}, 2000);</script> "; 
            }
         
        }

        else {
        
         ?>
        
        
        <!-- Si il n'y a pas de succes ou bien l'utilisateur n'est pas connecté : -->


                
                <form action="" method="POST" class="rounded checkout pb-5 mb-5 px-4 font-weight-bold">
                    <p class="text-center font-weight-bold pt-4"  style="font-size:large">Connexion</p>
                    <div class="form-group mb-4">
                        <label for="pseudo" style="font-size:small">Nom utilisateur</label>
                        <input type="pseudo" class="form-control" name="pseudo" id="pseudo" aria-describedby="pseudo">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1" style="font-size:small">Mot de pass</label>
                        <input type="password" class="form-control" name="mdp" id="exampleInputPassword1">
                    </div>
                    <button type="submit" name="submit" class="btn btn-outline-warning btn-block my-5 ">Valider</button>

                    <p class="mx-3" style="font-size:small">Pas encore fidéle de Noor ? <a href="inscription.php" class="text-white">Inscrivez-vous!</a></p>
                    

                </form>
                
            <?php
             }
            
            }

            ?>
                
        </div>
    </div>    
</div>

<?php require 'footer.php' ?>

 