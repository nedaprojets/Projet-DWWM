
<?php

require '../function.php';
require 'header2.php';

$pdo = connexion();

if(isset($_SESSION['pseudo_noor']) && $_SESSION['pseudo_noor'])
{

    echo "<script>
    window.location.replace('list.php');
    </script> ";

}
else{

    $erreur = null;
    $succes=null;


    $pseudoTable=array();
    $emailTable=array();

    $sql1="SELECT * from users ";
    $requete1 = $pdo->query($sql1);


    while($donnees1 = $requete1->fetch())
    {


        $pseudoTable[]=$donnees1['pseudo'];
        $emailTable[]=$donnees1['email'];

    }
    

    if(isset($_POST['inscription']))
    {
        if(!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['pseudo']) 
        && !empty($_POST['email']) && !empty($_POST['mdp']) && !empty($_POST['cmdp']))
        {
            
                    
                        $nom = htmlspecialchars($_POST['nom']);
                        $prenom = htmlspecialchars($_POST['prenom']);
                        $pseudo = htmlspecialchars($_POST['pseudo']);
                        $email = htmlspecialchars($_POST['email']);
                        $mdp = htmlspecialchars($_POST['mdp']);
                        $cmdp = htmlspecialchars($_POST['cmdp']);
                        // var_dump($nom);
                        // var_dump($prenom);
                        // var_dump($pseudo);
                        // var_dump($email);
                        // var_dump($mdp);
                        // var_dump($cmdp);

                        //Si le pseudonyme est trop court
                        if(strlen($pseudo) < 3)
                        {
                            $erreur[] = "Le pseudonyme doit comporter au moins 3 caractères";
                        }
                        if (in_array($pseudo, $pseudoTable)) 
                        {
                            $erreur[]=$pseudo.'   est déjà choisi';
                        }
                        if (in_array($email, $emailTable)) 
                        {
                            $erreur[]=$email.'   est déjà choisi';
                        }

                        //Si l'adresse e-mail n'est pas valide, je rajoute une erreur au tableau d'erreurs
                        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
                        {
                            $erreur[] = "Merci de renseigner un e-mail valide.";
                        }
                        //Si le mot de passe n'est pas égal à la confirmation, pareil.
                        if($mdp !== $cmdp)
                        {
                            $erreur[] = "Les deux mots de passe sont différents.";
                        }

                    
                        if(!$erreur)
                        {        
                            $sql = "INSERT INTO users (nom, prenom, pseudo, email, mdp,is_admin) 
                            VALUES (:nom, :prenom, :pseudo, :email, :mdp,:is_admin)";
                            $requete = $pdo->prepare($sql);
                            $resultat = $requete->execute(array(
                                'nom'    =>   $nom,
                                'prenom' =>   $prenom,
                                'pseudo' =>   $pseudo,
                                'email'  =>   $email,
                                'mdp'    =>   password_hash($mdp, PASSWORD_BCRYPT),
                                'is_admin'=>0
                            ));
                            $_SESSION['pseudo_noor'] = $pseudo;

                            $sql='SELECT id from users WHERE pseudo=:pseudo ';

                            $requete = $pdo->prepare($sql);
                            $resultat = $requete->execute(array(
                                'pseudo' => $pseudo
                            ));

                            $donnees = $requete->fetch();

                            $_SESSION['id_client_noor']=$donnees['id'];


                            // echo "<script>
                            // setTimeout(function(){ window.location.href= '../list.php';}, 2000);
                            //     </script>";

                        }
                        
        }
    }
}


if (!isset($_SESSION['pseudo_noor'])){

?>
                            
                                


    <div class="col-sm-4 mt-5 rounded inscription font-weight-bold p-5">

            <form action="" method="POST">
                <h1 class="text-center ">Inscription</h1>
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" class="form-control" id="nom" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" name="prenom" class="form-control" id="prenom" required>
                </div>
                <div class="form-group">
                    <label for="pseudo">Nom utilisateur</label>
                    <input type="text" name="pseudo" class="form-control" id="pseudo" required>
                </div>
                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp" required>
                    <small id="emailHelp" class="form-text text-muted">Nous ne partagerons jamais votre e-mail avec quelqu'un d'autre.</small>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="mdp" class="form-control" id="password1" required>
                </div>
                <div class="form-group">
                    <label for="password2">Confirmez votre mot de passe</label>
                    <input type="password" name="cmdp" class="form-control" id="password2" required>
                </div>
                
                <button type="submit" name="inscription" class="btn btn-outline-warning btn-block mb-3 text-dark">S'inscrire</button>
            </form>

        
       
    </div>

    
   
<?php

if($erreur){
    foreach($erreur as $err)
    {
        ?>
        
            
                
             <p class="alert alert-danger ml-5" ><?= $err.'<br />' ?> <br>
            
        
        
        <?php
    }
}
}
require 'footer.php';

?>