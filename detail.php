<?php

require 'index.php';

$pdo = connexion();

$id_user="";

?>

<!-- recuperation des infos de l'article -->

<?php



if(isset($_GET['id']))
{
    $id =(int)$_GET['id'];


    $sql = 'SELECT * FROM article WHERE id = :id';
    $requete = $pdo->prepare($sql);
    $requete->execute(array(
        'id' => $id
    ));
    $donnees = $requete->fetch();
    
    $json=$donnees['jsonfile'];
    $decode=json_decode($json);
    //les valeur sont 'string' dans le $array 


    // var_dump($decode);
    // avce cette facon je les rends integer , resultat : $newarray
    if($decode!='Taille Unique'){

        foreach($decode as $key => $value){
            $newvalue=(int)$value;
            $newarray[$key]=$newvalue;
        }

    }
    
    $nombre=$donnees['nombre'];
    // echo $nombre;

        if(isset($_POST['submit']))
        {
               
                if(isset($_SESSION['id_client_noor']))
                {
                    $id_user=$_SESSION['id_client_noor'];
                
                    if(isset($_POST['taillep']))
                    {
                    $taillepanier=    htmlspecialchars($_POST['taillep']);
                    }

                    else 
                    {
                        $taillepanier='Taille unique';
                    }

                    echo $taillepanier;


                    //insertion dans la table panier
                    
                    $sql  = "INSERT INTO panier (id_article,id_user,taille,nombre) values (:id_article,:id_user,:taille,:nombre)";

                    $requete = $pdo->prepare($sql);
                    $resultat = $requete->execute(array(
                    'id_article'     => $id,
                    'id_user'        => $id_user,
                    'taille'         => $taillepanier,
                    'nombre'         => 1
                    ));

                    if($resultat)
                    {   
                        $nombre--;
                        
                        if($decode=='Taille Unique')
                        {
                            $sql = "UPDATE article SET  nombre =:nombre WHERE id = :id";
                            $requete = $pdo->prepare($sql);
                            $resultat=$requete->execute(array(
                                'id'=> $id,
                                'nombre'  =>$nombre
                                
                            ));

                            if($resultat)
                                    {
                                        echo 'Article est ajouté à votre panier';
                                        // echo $nombre;
                                    }
                            
                        }
                        else {
                            foreach($newarray as $key => $value)
                            {
                                if($key == $taillepanier)
                                {
                                    if($newarray[$key] >0)
                                    {
                                        $newarray[$key]=$value-1;
                                        var_dump($newarray);

                                        $json=json_encode($newarray);

                                        //reduction 1 de la table article sur la taille choisi

                                        $sql = "UPDATE article SET  jsonfile =:jsonfile , nombre =:nombre WHERE id = :id";
                                        $requete = $pdo->prepare($sql);
                                        $resultat=$requete->execute(array(
                                            'id'=> $id,
                                            'jsonfile' =>$json,
                                            'nombre'  =>$nombre
                                            
                                        ));

                                        if($resultat)
                                        {
                                            echo 'Article est ajouté à votre panier';
                                        }
                                    }
                                    else 
                                    {
                                        echo 'Mojoodi tamam';
                                    }

                                }
                                
                            }
                        }
                    }

                }

            
        }

    // var_dump($tableautaille);
?>

    <div class="container-fluid " style="font-family: 'Open Sans Condensed', sans-serif;margin-bottom:50%;">

    
        <div class="row mt-2 px-0" >
            <div class="col-sm-4 mr-2">
                
                <!-- titre et prix-->
                <div class="row my-5" style="font-weight:bolder;font-size:200%;color:black;">

                    <div class="col-sm-8">
                        <b><?= ucfirst($donnees['titre'])  ?></b>
                    </div>

                    <div class="col-sm-4 ">
                        <h3 class="float-right font-weight-bold mt-2">
                                <?php
                                    
                                    if($donnees['promotion']==1){
                                    
                                        promotion($donnees);
                                    }
                                    
                                    else

                                    {

                                    echo $donnees['prix'].' €' ;

                                    }
                                    
                                    ?>
                        </h3>
                    </div>
                </div>

                <div class="row my-1 mx-1" >
                    
                    <b><?php
                        $str =strlen($donnees['descriptif']);

                        if  ( $str < 10)
                        
                        {

                        echo $donnees['descriptif'];

                        }

                        else
                        
                        {
                        echo substr($donnees['descriptif'], 0, 20).' ...';
                            
                        
                        }
                        
                        
                        ?>
                    </b>
                    
                    
                    
                    <a href="#plus" class="ml-3 text-danger" >Plus d'info </a>
                    
                </div>
                <div class="row my-3 mx-1">
                    <h6>Reference :  
                         <?= $donnees['reference'] ?>
                    </h6>
                </div>
            
       
                <div class="row my-3">
                    <div class="col-6">

                    
                        <form action="" method="POST">
                            <label for="taille" class="font-weight-bold mb-2">Taille </label><br>
                            <?php 
                            
                            
                            if($decode=='Taille Unique'){
                                
                                echo 'Taille unique' ;
                                     }

                                else {
                                
                                ?>
                                <select name="taillep"  class="form-control" id="taille">
                                    <?php
                                
                                    foreach($newarray as $key => $value){ 
                                     if($value > 0 )
                                        
                                        {?>

                                    <option class="mx-5 taille" value="<?= $key; ?>">

                                    
                                        <?php
                                        
                                        echo $key;

                                        ?>
                                    </option>

                                    <?php } }?>
                                </select>
                                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-7">
                <div class="row">
                    <div class="col-10 pr-1 img1">
                        <img src="upload/img/<?= $donnees['photo1'] ?>" alt="noor" width=100% height=100% id="<?= $donnees['photo2'] ?>" >
                    </div>
                    <div class="col-2 pl-1 img2">
                        <img src="upload/img/<?= $donnees['photo2'] ?>" alt="noor" width=100 height=100  id="<?= $donnees['photo1'] ?>">
                    </div>

                </div>
                
            </div>
        </div>
                <button type="submit" name="submit" class="btn btn-block btn-dark mt-5">Ajouter au panier + </button>
                <button type="submit" name="wishlist" class="btn btn-block  btn-warning my-5">Ajouter en favoris + </button>
            </form>
        
        <div id="plus" class="mt-5">
         <h3>Description :</h3>  

        <?= $donnees['descriptif'] ?>
        </div>
    </div>
</div>



<?php } require 'footer.php' ;