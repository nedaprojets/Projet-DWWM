<?php
require 'function.php';
require 'header.php';


$pdo = connexion();
$categorie=null;
$sous_categorie = null;
$succes = null;
$erreur = null;
$filenewname1 = $filenewname2 ='';
$sum=0;


if(isset($_SESSION['is_admin_noor']) && $_SESSION['is_admin_noor']==1)
{
    require 'panel.php';
   
    if(isset($_POST['submit']))
    {
        if(!empty($_POST['titre']) && !empty($_POST['prix'])  && !empty($_POST['taille']) 
        && !empty($_POST['nombre']) && !empty($_POST['descriptif']) && isset($_FILES['photo1']) && isset($_FILES['photo2']) 
        && !empty($_POST['newreference']))
       
        {
                $titre =                htmlspecialchars($_POST['titre']);
                $prix =                 floatval($_POST['prix']);
                $descriptif =           htmlspecialchars($_POST['descriptif']);
                $nombre =               (int)$_POST['nombre'];
                $taille=                $_POST['taille'];
                $json=                  json_encode($taille);
                $class=                 htmlspecialchars($_POST['newreference']);

                $tailles=tailleNombre($taille);
                $string = implode( '', $taille);
                $date_creation=frtoUsDate();

                $heure_exact=frtoUstime();
                // echo $string ;

                if($string=='Taille Unique')
                {   
                    $sum=$nombre;
                }
                else 

                {

                    foreach($taille as $key => $value)
                    {
                        $sum=$sum+(int)$value;
                    }

                }

                if($class=='non'){

                    $letters=letters($pdo);
                    $numbers=generatorNumber($pdo);
                    $reference=$letters.'-'.$numbers;
                    $array=allreferences($pdo);
                    $all_references=json_encode($array);
                    
                    
                }
                else if($class=='yes') {

                    $letters=generatorLetter($pdo);
                    $numbers=100;
                    $reference=$letters.'-'.$numbers;
                    $array=allreferences($pdo);
                    array_push($array, $letters);
                    $all_references=json_encode($array);

                    
                }

                
                
                if(isset($_SESSION['sous_categorie']) && isset($_SESSION['categorie']))
                    {
                        $categorie=$_SESSION['categorie'];
                        $sous_categorie=$_SESSION['sous_categorie']; 

                    }
                
                if(isset($_POST['pourcentage']) && (int)$_POST['pourcentage']==!0)
                {   
                    $pourcentage =          (int)$_POST['pourcentage'];
                    $promotion=1;
                }
                else
                {
                    $pourcentage=0;
                    $promotion=0;
                }  


                
                // si le nombre totale des tailles sont egal à celui de "nombre" , les traitements se continuent. 

                if($sum==$nombre)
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

                
                    $sql = "UPDATE reference SET last_number=:last_number ,last_letter=:last_letter,last_reference=:last_reference , all_references=:all_references";
                    $requete = $pdo->prepare($sql);
                    $resultat=$requete->execute(array(
                        'last_number'          => $numbers,
                        'last_letter'          => $letters,
                        'last_reference'      => $reference,
                        'all_references'        =>$all_references 
                        ));

                        if($resultat1) {
                    
                        $sql = "INSERT INTO article (titre, prix, categorie, sous_categorie,jsonfile,nombre,photo1,photo2,descriptif,date_creation,heure, promotion,pourcentage,nouvaute,reference) 
                        VALUES (:titre, :prix, :categorie, :sous_categorie,:jsonfile,:nombre, :photo1, :photo2,:descriptif, :date_creation, :heure, :promotion,:pourcentage,:nouvaute,:reference)";
                        
                        $requete = $pdo->prepare($sql);
                        $resultat = $requete->execute(array(
                            'titre'          => $titre,
                            'prix'           => $prix,
                            'categorie'      => $categorie,
                            'sous_categorie' => $sous_categorie,
                            'jsonfile'       => $json,
                            'photo1'         => $filenewname1,
                            'photo2'         => $filenewname2,
                            'descriptif'     => $descriptif,
                            'date_creation'  => $date_creation,
                            'heure'          => $heure_exact,
                            'promotion'      => $promotion,
                            'pourcentage'    =>$pourcentage,
                            'nombre'         =>$nombre,
                            'reference'      =>$reference,
                            'nouvaute'       => 1
                        ));

                    
                    

                        if($resultat){
                            
                            $sqlid="SELECT * FROM article ORDER BY id DESC LIMIT 1";
                            $requeteid = $pdo->query($sqlid);
                            $donnees = $requeteid->fetch();
                        
                            $id=$donnees['id'];
                        // echo $id;

                            

                            $succes='Article bien ajouté en BDD avec les infos suivantes:';
                        }
                    }

                }
                else {
                    echo 'Le nombre que vous avez saisi n\'est pas correct.Veuillez verifier . '.$nombre.'('.$sum.')';
                }
            
        }
        else
        {
            echo 'Veuillez Ramplir tous les champs';
        }

    }
            
?>

    
                <?php 
                    if($erreur)
                    {
                        echo $erreur;
                    }
                    if($succes)
                    {   
                        echo '<div class="alert alert-primary"><u class="font-weight-bold">'.$succes.'</u>';
                        echo '<p class="font-weight-italic">Titre : '.$titre.'<br>Prix: '.$prix.'<br>Categorie: '.$categorie.'<br> Sous-categorie : '.$sous_categorie.'<br>Description :'.$descriptif.'<br>TAILLES :'.$tailles.'reference:'.$reference.'</p><br>';
                        
                        echo '<a href="modification.php?id='.$id.'" class="btn btn-warning btn-block">Pour la modifier cliquer ici</a></div>';

                        
                        
                        
                        resetArticle();
                        
                    }
                    
                    else {
                    
             
                ?>
<div class="container-fluid px-0">
<div class="alert alert-info text-left shadow-sm  rounded mt-3 ">Bienvenue , Admin :  <?= $_SESSION['pseudo_noor'];?>!

<a href="deconnexion.php" class="float-right mr-5 text-reset">Deconnexion</a></div>

            <div class="row mb-2">
                
                <div class="col-2"></div>
                <div class="col-4 shadow-lg p-3  bg-white rounded mx-2">
                        <div class="row">
                           <p class="ml-5 mb-2"> Categorie</p> 
                            
                                <form action="" method="POST" class="my-5 mx-5">
                                    <div class="form-group mb-2">
                                        <select name="categorie" id="categorie" class="form-control">
                                            <option value="">------</option>
                                            <option value="femme">Femme</option>
                                            <option value="homme">Homme</option>
                                            <option value="Acc_f">Accessoire Femme</option>
                                            <option value="Acc_h">Accessoire Homme</option>
                                        </select>
                                    </div>
                                </form>

                                
                                        <?php
                                        

                                        if(isset($_POST['categorie']))
                                        {   if(isset($_SESSION['sous_categorie']))
                                            {
                                            unset($_SESSION['sous_categorie']);
                                            }
                                            $categorie=htmlspecialchars($_POST['categorie']);
                                            echo '<br>Le catgeorie est bien : '.$categorie;
                                            $_SESSION['categorie']=$categorie;
                                        }

                                        ?>

                                
                        </div>

                        <div class="row">
                                    <form action="" method="POST" class="mx-5 my-5" enctype="multipart/form-data">
                                    
                                        <?php if ($categorie=='femme'){?>

                                        Femme
                                            <select name="sous_categorie" id="sous_categorie" class="form-control">
                                            
                                                <option value="">------</option>
                                                <option value="Robe">Robe</option>
                                                <option value="Chemises">Chemises</option>
                                                <option value="T-shirt">T-shirt</option>
                                                <option value="Jupes">Jupes</option>
                                                <option value="Jean">Jean</option>
                                                <option value="Veste">Veste</option>
                                                <option value="Pantalon">Pantalon</option>
                                                <option value="Short">Short</option>
                                            
                                            </select>
                                        

                                        <?php } if ($categorie=='homme'){?>

                                        Homme
                                        <select name="sous_categorie" id="sous_categorie" class="form-control">
                                            
                                            <option value="">------</option>
                                            <option value="T-shirt">T-shirt</option>
                                            <option value="Jean">Jean</option>
                                            <option value="Chemises">Chemises</option>
                                            <option value="Pantalon">Pantalon</option>
                                            <option value="Veste">Veste</option>
                                            

                                        </select>
                                        

                                        <?php } if ($categorie=='Acc_f'){?>
                                        Accessoire-Femme
                                        <select name="sous_categorie" id="sous_categorie" class="form-control" >

                                                <option value="">------</option>
                                                <option value="Sac">Sac</option>
                                                <option value="Bracelet">Bracelet</option>
                                                <option value="Ceinture">Ceinture</option>
                                                <option value="Montre">Montre</option>


                                        </select>

                                        <?php } if ($categorie=='Acc_h'){?>
                                            Accessoire-homme
                                            <select name="sous_categorie" id="sous_categorie" class="form-control">

                                                    <option value="">------</option>
                                                    <option value="Sac">Sac</option>
                                                    <option value="Bracelet">Bracelet</option>
                                                    <option value="Ceinture">Ceinture</option>
                                                    <option value="Montre">Montre</option>

                                            </select>
                                        
                                    <?php } ?>

                                
                                    </form>


                                    
                                        <?php
                                        
                                        
                                        if(isset($_POST['sous_categorie']))
                                        {
                                            $sous_categorie=htmlspecialchars($_POST['sous_categorie']);
                                            $_SESSION['sous_categorie']=$sous_categorie;
                                        }

                                        ?>

                                    <?php
                                    if(isset($_SESSION['sous_categorie']) && isset($_SESSION['categorie']))
                                    {
                                    $categorie=$_SESSION['categorie'];
                                    $sous_categorie=$_SESSION['sous_categorie'];

                                    echo $categorie.'<br>'.$sous_categorie;

                                    }
                                      ?>

                    </div>
                    <div class="row">
                        <form action="" method="POST" class="p-5" enctype="multipart/form-data">


                        <?php if(isset($sous_categorie )){
                                
                               

                                foreach($taille1 as $t){
                                    if($sous_categorie == $t )
                                {
                                ?>

                                -----Les nombre  disponible sur les tailles ---- <br>
                                <p class="text-danger">XS</p>
                                
                                <input type="number" name="taille[XS]"  min="0" >
                                <p class="text-danger">S</p>
                                <input type="number" name="taille[S]"  min="0">
                                <p class="text-danger">M</p>
                                <input type="number" name="taille[M]"  min="0">
                                <p class="text-danger">L</p>
                                <input type="number" name="taille[L]"  min="0">
                                <p class="text-danger">XL</p>
                                <input type="number" name="taille[XL]" min="0">
                                <p class="text-danger">XXL</p>
                                <input type="number" name="taille[XXL]" min="0">


                                <?php } }
                            
                                foreach($taille2 as $t){
                                    if($sous_categorie == $t )
                                {
                                ?>

                                ---- Les nombre  disponible sur les tailles ----<br>
                                <p class="text-danger">32</p> 
                                <input type="number" name="taille[32]" min="0">
                                <p class="text-danger">34</p>
                                <input type="number" name="taille[34]" min="0"><br>
                                <p class="text-danger">36</p> 
                                <input type="number" name="taille[36]" min="0"><br>
                                <p class="text-danger">38</p>
                                <input type="number" name="taille[38]" min="0"><br>
                                <p class="text-danger">40</p>
                                <input type="number" name="taille[40]" min="0"><br>
                                <p class="text-danger">42</p>
                                <input type="number" name="taille[42]" min="0"><br>
                                <p class="text-danger">44</p>
                                <input type="number" name="taille[44]" min="0"><br>
                                <p class="text-danger">46</p>
                                <input type="number" name="taille[46]" min="0"><br>

                                <?php } }

                                foreach($taille3 as $t1){
                                    if($sous_categorie == $t1 )
                                   
                                { echo 'Taille Unique';
                                ?>
                                    <input type="hidden" name="taille[]" value="Taille Unique">
                                <?php
                                    
                                }}
                            }
                            
                             ?>

                        
                    </div>

                                    
                
                </div>
                <div class="col-4 shadow-lg p-3  bg-white rounded mx-2">
                                        <b>C'est une nouvelle classification?</b>    

                                        <input type="radio" name="newreference" value="non" > Non
                                        <input type="radio" name="newreference" value="yes" > oui
                                        
                                      <p class="mt-2"> Titre</p> 
                                        <input type="text" name="titre" class="form-control my-2" required>
                                        Prix
                                        <input type="number" name="prix" step="0.01" class="form-control mb-2" required>

                                            pourcentage(promotion)
                                            <input type="number" min="0" max="99" name="pourcentage" class="form-control mb-2" >
                                            Nombre en total
                                            <input type="number" min="1"  name="nombre" class="form-control mb-2" >
                                        <label for="descriptif">Descriptif</label>
                                        <textarea class="form-control" name="descriptif"  id="descriptif" rows="3" required></textarea>
                                        
                                        <div class="custom-file my-3">
                                            <input type="file" name="photo1" class="custom-file-input" id="photo1" required>
                                            <label class="custom-file-label" for="photo1">Choisir photo</label>
                                        </div>
                                        
                                        <div class="custom-file">
                                            <input type="file" name="photo2" class="custom-file-input" id="photo2" required>
                                            <label class="custom-file-label" for="photo2">Choisir photo</label>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-block my-5" name="submit">Enregistrer</button>
                                </form>
                                    
                </div>

            </div>
</div>
                        </div>
<?php
  }  }
                
require 'footer.php';
?>
