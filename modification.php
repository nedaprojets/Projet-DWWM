<?php


require 'function.php';
require 'header.php';
$pdo = connexion();
$succes = null;
$erreur = null;

$sum=0;


if(isset($_SESSION['is_admin_noor']) && $_SESSION['is_admin_noor']==1)
{
    require 'panel.php';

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
           
            // date francais 
            $format_us = $donnees['date_creation'];
            $format_fr = implode('-',array_reverse  (explode('-',$format_us)));

            // recuperation des references meres 
            $references=allreferences($pdo);

            //reference de l'article
            $reference=$donnees['reference'];
            if($decode!='Taille Unique')
            {
                foreach($decode as $key => $value)
                {
                    $newvalue=(int)$value;
                    $newarray[$key]=$newvalue;
                }
            }
            $nombre=$donnees['nombre'];
            $reference2=explode('-',$reference);
            
            
           $allreferences_to_compare=references($pdo);
           $filenewname1 =$donnees['photo1'];
           $filenewname2 =$donnees['photo2'];

        //traitement de UPDATE


            if(isset($_POST['submit']))
            {
                if(!empty($_POST['titre']) && !empty($_POST['prix'])  && !empty($_POST['descriptif']) 
                  && !empty($_POST['reference1'])&& isset($_POST['pourcentage'])&& !empty($_POST['reference2'])
                  && !empty($_POST['nouvaute']) && !empty($_POST['categorie']) && !empty($_POST['sous_categorie'])
                 
                  )
               
                {
                        $titre =                htmlspecialchars($_POST['titre']);
                        $prix =                 floatval($_POST['prix']);
                        $descriptif =           htmlspecialchars($_POST['descriptif']);
                        $nouvaute =             (int)$_POST['nouvaute'];
                        $pourcentage =          (int)$_POST['pourcentage'];
                        $newnombre =            (int)$_POST['nombre'];
                        $newreference=          htmlspecialchars($_POST['reference1']).'-'.(int)$_POST['reference2'];
                        $categorie=             htmlspecialchars($_POST['categorie']);
                        $sous_categorie=        htmlspecialchars($_POST['sous_categorie']);

                        $sum=0;
                        if((int)$_POST['pourcentage']==!0)
                        {   
                            $pourcentage =          (int)$_POST['pourcentage'];
                            $promotion=1;
                        }
                        else
                        {
                            $pourcentage=0;
                            $promotion=0;
                        } 
                      if($decode!='Taille Unique')
                      {
                        $taille=$_POST['taille'];
                        
                        foreach($taille as $key => $value)
                            {
                                $sum=$sum+(int)$value;
                                
                            }
                      }

                      else 
                      {
                          $taille='Taille Unique';
                          $sum=$newnombre;
                      }
                      
                      $json2=json_encode($taille);
                        
                        echo $filenewname1.'<br>';
                        echo $filenewname2.'<br>';
                        echo $titre.'<br>';
                        echo $prix.'<br>';
                        echo $categorie.'<br>';
                        echo $sous_categorie.'<br>';
                        echo $pourcentage.'<br>';
                        echo $newreference.'<br>';
                        echo $nouvaute.'<br>';
                        echo $json.'<br>';
                        echo $categorie.'<br>';
                        echo $sous_categorie.'<br>';

                           
                            if(isset($_FILES['photo1']))
                            {
                                if($_FILES['photo1']['error'] == 0)
                                {
                                    if($_FILES['photo1']['size'] <= 2000000) // Taille maximale : 2Mo
                                    {
                                        $info_photo1 =      pathinfo($_FILES['photo1']['name']);
                                        $extension_is1 =    $info_photo1['extension'];
                                        $filename1 =        $info_photo1['filename'];
                                        $liste_extensions = array('jpeg', 'jpg', 'png');
            
                                        if(in_array($extension_is1, $liste_extensions)) 
                                        {
                                            $file_validation = 0;
                                            $filenewname1 =  $filename1.time().'.'.$extension_is1;
                                            //var_dump($filenewname1);
                                            $resultat1 =     move_uploaded_file($_FILES['photo1']['tmp_name'],'upload/img/'.$filenewname1);
                                            
                                            if($filenewname1) 
                                            {
                                                
                                                
                                                echo '<p class="alert alert-primary"> Le fichier <strong>'.$filename1.'</strong> a été uploadé avec succès !<img src="upload/img/'.$filenewname1.'" width=70 height=70 class="ml-5"><br>';
                                                
                                                $file_validation = 1;
                                            }
                                            else 
                                            {
                                            echo "Veuillez sélectionner une extension valide (.jpeg, .jpg ou .png)"; 
                                            }
                                        }
                                        else 
                                        {
                                            echo "Veuillez sélectionner une extension valide (.jpeg, .jpg ou .png)"; 
                                        }
                                    }
                                    else 
                                    {
                                        echo "Le fichier est trop volumineux";
                                                
                                        
                                    }
                                }
                            }
                            else {echo 'no file 1'; } 
                            if( isset($_FILES['photo2']))
                            {
                                if($_FILES['photo2']['error'] == 0)
                                {
                                        if($_FILES['photo2']['size'] <= 2000000) // Taille maximale : 2Mo
                                        {
                                            $info_photo2 =      pathinfo($_FILES['photo2']['name']);
                                            $extension_is2 =    $info_photo2['extension'];
                                            $filename2 =        $info_photo2['filename'];
                                            $liste_extensions = array('jpeg', 'jpg', 'png');
            
                                            if(in_array($extension_is2, $liste_extensions)) 
                                            {
                                                $file_validation = 0;
                                                $filenewname2 =  $filename2.time().'.'.$extension_is2;
                                                //var_dump($filenewname2);
                                                $resultat2 =     move_uploaded_file($_FILES['photo2']['tmp_name'],'upload/img/'.$filenewname2);
                                                
                                                if($filenewname2) 
                                                {
                                                    
                                                    echo '<p class="alert alert-primary py-3"> Le fichier <strong>'.$filename2.'</strong> a été uploadé avec succès !<img src="upload/img/'.$filenewname2.'" width=70 height=70 class="ml-5" ><br>';
                                                                
                                                    $file_validation = 1;
                                                }
                                                else 
                                                {
                                                
                                                echo "Erreur d'envoi du fichier".$filename2.". Veuillez réessayer."; 
                                                
                                                }
                                            }
                                            else 
                                            {
                                                
                                            echo "Veuillez sélectionner une extension valide (.jpeg, .jpg ou .png)"; 
                                                            
                                            }
                                        }
                                        else 
                                        {
                                            echo "Le fichier ".$filename2." est trop volumineux.";
                                        }
                                }
                            }
                            else 
                            {
                                echo 'nofile 2';
                            }
                            
                        if($sum==$newnombre)
                            {
                            $sql = "UPDATE article SET titre=:titre ,prix=:prix,nombre=:nombre , pourcentage=:pourcentage , promotion=:promotion , nouvaute=:nouvaute , categorie=:categorie , sous_categorie=:sous_categorie , jsonfile=:jsonfile , reference=:reference , photo1=:photo1 , photo2=:photo2 , descriptif =:descriptif WHERE id=:id";

                                $requete = $pdo->prepare($sql);
                                $resultat = $requete->execute(array(
                                    'id'             =>$id,
                                    'titre'          => $titre,
                                    'prix'           => $prix,
                                    'categorie'      => $categorie,
                                    'sous_categorie' => $sous_categorie,
                                    'jsonfile'       => $json2,
                                    'photo1'         => $filenewname1,
                                    'photo2'         => $filenewname2,
                                    'descriptif'     => $descriptif,
                                    'promotion'      => $promotion,
                                    'pourcentage'    => $pourcentage,
                                    'nombre'         => $newnombre,
                                    'reference'      => $newreference,
                                    'nouvaute'       => $nouvaute

                                    ));

                                    if($resultat)
                                    {
                                
                                        $succes='Article bien  Modifié';
                                    }
                             
        
                        }
                        else {
                            echo 'Le nombre que vous avez saisi n\'est pas correct.Veuillez verifier . '.$nombre.'('.$sum.')';
                        }
                        
                    }

                    else
                    {
                        echo 'Veuillez Ramplir tous les champs';
                        echo $filenewname1.'<br>';
                        echo $filenewname2.'<br>';
                        echo $titre.'<br>';
                        echo $prix.'<br>';
                        echo $categorie.'<br>';
                        echo $sous_categorie.'<br>';
                        echo $pourcentage.'<br>';
                        echo $newreference.'<br>';
                        echo $nouvaute.'<br>';
                        echo $json2.'<br>';
                        echo $categorie.'<br>';
                        echo $sous_categorie.'<br>';

                        

                    }
                }
                if($erreur){
                    echo $erreur;
                }
                if($succes){
                    echo $succes;
                }
                else {
            ?>
            
        

            <table class="table table-striped">       
                <thead>
                    <tr>
                        <th scope="col">id</th>
                        <th scope="col">date insertion</th>
                        <th scope="col">titre</th>
                        <th scope="col">prix</th>
                        <th scope="col">reference</th>
                        <th scope="col">nouvauté</th>
                        <th scope="col">nombre</th>
                        <th scope="col">pourcentage</th>
                        
                        
                        


                    </tr>
                </thead>

    

            
                <tbody> 
                    <form action="" method="POST" enctype="multipart/form-data">
                        <tr>
                            <th scope="row">
                                <b href="voirplus.php?id=<?= $donnees['id']?>">
                                  <?= $donnees['id']; ?> 
                                </b>
                            </th>

                            <td>
                                <?= $format_fr;  ?>
                            </td>

                            <td >
                                <input type="text" name="titre" value="<?= $donnees['titre'];?>" class="form-control">
                            </td>
                       
                            <td >
                                 <input type="number" name="prix" value="<?= $donnees['prix'];?>" class="form-control">
                            </td>

                            <td >

                                <select name="reference1"  class="form-control" id="taille">

                                    <?php
                                
                                    foreach($references as $key => $value){ 
                                    
                                        
                                        {?>

                                    <option class="mx-5 refernce" value="<?= $value; ?>"
                                    
                                        <?php 

                                        if($value==$reference2[0]){
                                            echo 'selected';
                                        }

                                        ?> >
                                    
                                    
                                    

                                    
                                        <?php
                                        
                                        echo $value;
                                        
                                        ?>
                                    </option>

                                    <?php } }?>

                                </select>
                                <input type="number" name="reference2" value="<?= $reference2[1]; ?>" class="form-control"> 

                            </td>
                            
                            <td>
                                   <select  name="nouvaute" >
                                      <option value="<?= $donnees['nouvaute'];?>">
                                        <?= $donnees['nouvaute'];?>
                                      </option>
                                      <option value="<?php contre($donnees['nouvaute']); ?>">
                                        <?php contre($donnees['nouvaute']); ?>
                                      </option> 
                                   </select>  
                            </td>

                            <td >

                                <input type="number" name="nombre" value="<?= $donnees['nombre'];?>" class="form-control">   
                                
                            </td>

                            <td >
                                <input type="number" name="pourcentage" value="<?= $donnees['pourcentage'];?>" class="form-control">
                                
                            </td>


                        </tr>
                        
                        
                       
                </tbody>
                    
                    

            </table>
                
                <br>

               
                    <div class="row mx-5">


                        <div class="col-4">
                                <img src="upload/img/<?= $donnees['photo1'];?>" style="width:100px; height:100px;">
                                <div class="custom-file">
                                    <input type="file" name="photo1" class="custom-file-input" required>
                                    <label class="custom-file-label" for="photo1">Choisir photo 1</label>
                                     
                                </div> 
                                    <img src="upload/img/<?= $donnees['photo2'];?>" style="width:100px; height:100px;">    
                              
                                <div class="custom-file">
                                 
                                <input type="file" name="photo2" class="custom-file-input"  required>
                                    <label class="custom-file-label" for="photo1">Choisir photo 2</label>
                                    
                                </div>
                        </div>
                        <div class="col-4">
                            les nombres sur chaque taille: <br> 

                                <?php
                                if($decode!='Taille Unique')
                                {
                                    foreach($decode as $key => $value)
                                    { 
                                            ?>

                                            <?= $key; ?>

                                            : 
                                            <input type="number" name="taille[<?= $key ?>]" value="<?= $value?>" class="form-control">
                                            <br>
                                <?php 
                                    
                                    } 
                                    
                                    
                                ?>
                                    
                        </div>
                        <div class="col-4">
                    
                                    <p class="">Choisir la categorie </p> 
                                        <select name="categorie" id="categorie" class="form-control">
                                            <option value="">------</option>
                                            <option value="femme">Femme</option>
                                            <option value="homme">Homme</option>
                                            
                                        </select>
                                        Sous categorie
                                    <select name="sous_categorie" id="sous_categorie" class="form-control">
                                            <option value="">------</option>
                                            <option value="T-shirt">T-shirt</option>
                                            <option value="Jean">Jean</option>
                                            <option value="Chemises">Chemises</option>
                                            <option value="Pantalon">Pantalon</option>
                                            <option value="Veste">Veste</option>
                                            <option value="Jupes">Jupes</option>
                                            <option value="Short">Short</option>
                                    </select>
                                
                        
                            <?php }

                            else { ?>

                            <h6>Taille unique</h6> <br>           

                       
                            <p >Choisir la categorie </p> 
                                        <select name="categorie" id="categorie" class="form-control">
                                            <option value="">------</option>
                                            <option value="Acc_f">Accessoire Femme</option>
                                            <option value="Acc_h">Accessoire Homme</option>
                                            
                                        </select>
                                        <p class="">Choisir la sous categorie </p> 
                                    <select name="sous_categorie" id="sous_categorie" class="form-control">
                                                <option value="">------</option>
                                                <option value="Sac">Sac</option>
                                                <option value="Bracelet">Bracelet</option>
                                                <option value="Ceinture">Ceinture</option>
                                                <option value="Montre">Montre</option>
                                    </select>
                                
                        </div>
                       <?php 
                       }
                       ?>
                    </div>
                
                        <div class="row my-5 mx-5">
                                

                        </div>

                        <div class="row">
                            
                                
                        </div>
                            
                    <textarea name="descriptif"  rows="3" class="form-control">
                        <?= $donnees['descriptif'];?>
                    </textarea>


                    <button type="submit" name="submit" class="btn btn-block btn-success my-5">Valider les changement</button>

                </form>
     </div>

<?php  } } }  require 'footer.php';?>


                