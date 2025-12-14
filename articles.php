<?php
require 'function.php';
require 'header.php';



$pdo = connexion();
if(isset($_SESSION['is_admin_noor']) && $_SESSION['is_admin_noor']==1)
{
    require 'panel.php';

?>
 <h6 class="text-center"> Modification</h6>  
<table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">titre</th>
                            <th scope="col">prix</th>
                            <th scope="col">reference</th>
                            <th scope="col">date insertion</th>
                            <th scope="col">nouvauté</th>
                            <th scope="col">nombre</th>
                            <th scope="col">pourcentage</th>
                            <th scope="col">photo1</th>
                            <th scope="col">modifier</th>
                            <th scope="col">supprimer</th>
                            


                        </tr>
                    </thead>

                

                    <tbody>


                    <?php
                        
                        $sql="SELECT * FROM article";
                        $reponse = $pdo->query($sql);
                        
                        while($donnees = $reponse->fetch())
                            {   
                                $format_us = $donnees['date_creation'];
                                $format_fr = implode('-',array_reverse  (explode('-',$format_us)));
                                
                                
                        ?>
                        <form action="modification.php" method="POST">
                        <tr>
                            <th scope="row">
                                <a href="voirplus.php?id=<?= $donnees['id']?>" name="id<?= $donnees['id']?>">
                                  <?= $donnees['id']; ?> 
                                </a>
                            </th>

                    

                            <td >
                                <?= $donnees['titre'];?>
                                
                            </td>
                       
                            <td >
                                   <?= $donnees['prix'];?>
                            </td>
                            
                        
                        
                            <td >
                                <?= $donnees['reference']; ?>
                            </td>


                            <td><?= $format_fr;  ?>
                            </td>
                        
                        
                            
                            <td >
                                <?= $donnees['nouvaute']; ?>
                            </td>

                            <td >
                                <?= $donnees['nombre'];?>
                            </td>

                            <td >
                                <?= $donnees['pourcentage'];?>
                            </td>

                            <td >
                                <img src="upload/img/<?= $donnees['photo1'];?>" style="width:50px; height:50px;">
                            </td>

                            <td>
                                <a href="modification.php?id=<?= $donnees['id']?>">Modifier</button>
                            </td>
                            
                            <td>
                                <a href="supprim.php?id=<?= $donnees['id']?>" class="text-danger">Supprimer</button>
                            </td>
                        </tr>
                        
                        <?php  
                        
                                
                            }  ?>
                        </form>
                       
                    </tbody>
                    
                    

                </table>
                <hr>

                

                
                        </div>
         



<?php  } require 'footer.php' ; ?>