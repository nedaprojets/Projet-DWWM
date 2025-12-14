<?php

if(isset($_SESSION['is_admin_noor']) && $_SESSION['is_admin_noor']==1)
{
   
    if(isset($_POST['submit']))
    {
        if(!empty($_POST['titre']) && !empty($_POST['prix'])  && !empty($_POST['taille']) 
        && !empty($_POST['nombre']) && !empty($_POST['descriptif']) && isset($_FILES['photo1']) && isset($_FILES['photo2'])  )
       
        {
            $titre =                htmlspecialchars($_POST['titre']);
            $prix =                 floatval($_POST['prix']);
            $descriptif =           htmlspecialchars($_POST['descriptif']);
            $nombre =                 (int)$_POST['nombre'];
            $taille=                $_POST['taille'];
            $json=json_encode($taille);
            $sum=0;

            $tailles=tailleNombre($taille);
            
            
            if(isset($_POST['pourcentage']) && (int)$_POST['pourcentage']==!0)
            {   
                $pourcentage =          (int)$_POST['pourcentage'];
                $promotion=1;
            }

            else
            {
                $promotion=0;
            }  
            
            foreach($taille as $key => $value){
                $sum+=$value;
            }
            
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

            

               
            $sql = "UPDATE article SET titre=:titre, prix=:prix ,jsonfile=:jsonfile,nombre=:nombre,photo1=:photo1,photo2=:photo2,descriptif=:descriptif,promotion=:promotion,pourcentage=:pourcantage,nouvaute=:nouvaute WHERE id=:id";
            
            $requete = $pdo->prepare($sql);
            $resultat = $requete->execute(array(
                'titre'          => $titre,
                'prix'           => $prix,
                'jsonfile'       => $json,
                'photo1'         => $filenewname1,
                'photo2'         => $filenewname2,
                'descriptif'     => $descriptif,
                'promotion'      => $promotion,
                'pourcentage'    =>$pourcentage,
                'nombre'         =>$nombre,
                'nouvaute'       => 1
            ));

        }
    }
}
            ?>