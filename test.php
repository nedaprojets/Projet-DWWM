<?php
require 'index.php';

$pdo = connexion();





// $sql = "INSERT INTO article (titre, prix, categorie, sous_categorie, couleur,  taille, photo1, photo2,discriptif,date_creation, heure, promotion,nouvaute) VALUES (:titre, :prix, :categorie, :sous_categorie, :couleur, :taille,:discriptif, :photo1, :photo2, :date_creation, :heure, :promotion,:nouvaute)";
// $pdo= new PDO('mysql:host=localhost;dbvalue=shop;port=3306;charset=utf8','root','');
//             $requete = $pdo->prepare($sql);
//             $resultat = $requete->execute(array(
//                 'titre'          => '$titre',
//                 'prix'           => '$prix',
//                 'categorie'      => '$categorie',
//                 'sous_categorie' => '$sous_categorie',
//                 'couleur'        => '$couleur',
//                 'taille'         => '$tailles',
//                 'photo1'         => '$filenewvalue1',
//                 'photo2'         => '$filenewvalue2',
//                 'discriptif'     =>'$dis',
//                 'date_creation'  => '$date_creation',
//                 'heure'          => '$heure_exact',
//                 'promotion'      =>  0,
//                 'nouvaute'       =>  1
//             ));
// var_dump($resultat);


// $id=10;

//                             $sql="SELECT photo2 FROM article where id=:id";
//                             $requete = $pdo->prepare($sql);

//                             $requete->execute(array(
//                                 'id' => $id
//                             ));

//                             $donnees2 = $requete->fetch();
//


// echo ' '.$donnees2['photo2'];

// if(isset($_POST['submit']))
// {


//     $taille= $_POST['taille'];
//     // $taillem=implode( ',', $taille );
//     // $taillek=array_keys($taille);
//     // var_dump($taillem);
//     // var_dump($taillek);
//     $json=json_encode($taille);
//     $taillem=tailleNombre($taille);
//     $array=json_decode($json);
//     var_dump($array);
//     var_dump($json);


// }

// $array=[
//     's'=>5,
//     'y'=>10
// ];
//     foreach($array as $key => $value){
//         if($key == 'y'){
//             $array[$key]=$value-1; 
//             var_dump($array);
//         }
       
//     }
// echo $array['s'];



// function ustoFrDate($donnees){
//     $format_us = $donnees['date_creation'];
//     $format_fr = implode('-',array_reverse  (explode('-',$format_us)));
//     return $format_fr;
// }

// for ($x = 65; $x < 90; $x++) {
//     $y = chr($x);
//     echo $y;
//     echo "<br>";
// }

// function letters($pdo){

//     $sql='SELECT * FROM reference';
//     $requete = $pdo->query($sql);
//     $donnees = $requete->fetch();
//     $letters=$donnees['last_reference_letter'];
//     return $letters;
// }


// function generatorLetter($pdo){
//     $sql='SELECT * FROM reference';
//     $requete = $pdo->query($sql);
//     $donnees = $requete->fetch();
//     $letter=$donnees['last_reference_letter'];
//     $third=substr($letter, -1);
//     $second=substr($letter, -2,1);
//     $first=substr($letter, -3,1);
    
// //generation des lettres commence : 
//     if(ord($third)<89){
//         $newletters=$first.$second.chr(ord($third)+1);
//         echo $newletters;
//     }
//     else if(ord($second)<89){
//         $newletters=$first.chr(ord($second)+1).$third;
//         echo $newletters;
//     }
//     else if(ord($first)<89){
//         $newletters=chr(ord($first)+1).$second.$third;
//         echo $newletters;
//     }
    

// }
// function generatorNumber($pdo){
//     $sql='SELECT * FROM reference';
//     $requete = $pdo->query($sql);
//     $donnees = $requete->fetch();
//     return $donnees['last_reference_number']+1;
// }

// generatorLetter($pdo);
// $class='non';
// if($class=='non'){
//     $reference=letters($pdo).'-'.generatorNumber($pdo);
// }
// else if($class=='yes') {
//     $reference=(generatorLetter($pdo)).'-'.'100';
// }

// echo $reference;

// $sql='SELECT sous_categorie FROM article WHERE categorie=:categorie';
//     $requete = $pdo->prepare($sql);
//     $requete->execute(array(
//         'categorie'=>'femme'
//         ));
//  while( $donnees = $requete->fetch()){
//      echo $donnees['sous_categorie'];
//  }

    // foreach($homme as $h){
    // echo    '<li>
    //             <a href="resultat.php?sous='.$h.'" class="text-warning">'.
    //                $h.'
    //             </a>
    //         </li>';
    // }
    
    // $sql1="SELECT * from users ";
    // $requete1 = $pdo->query($sql1);

    // $emailTable=array();

    // while($donnees1 = $requete1->fetch())
    // {

    //     $emailTable[]=$donnees1['email'];
    //     $pseudoTable[]=$donnees1['pseudo'];


    // }
    // var_dump($pseudoTable);
    // var_dump($emailTable);   

    // $array=['AAA-100','AAB-100','AAC-100','AAD-100'];
    // $json=json_encode($array);

    // // $sql='UPDATE reference SET all_references=:all_references';
   
    // // $requete = $pdo->prepare($sql);
    // //                      $requete->execute(array(
    // //                     'all-references'        =>$json
    // //                     ));
    // var_dump($json);

    

                    
                    // var_dump($array);


                    // Declare an empty array 
// $empty_array = array(); 
//    var_dump($empty_array);
// // Use array index to check 
// // array is empty or not 
// if( sizeof($empty_array) == 0 ) 
//     echo "Empty Array"; 
// else
//     echo "Non-Empty Array"; 
$array=['AAA-100','AAB-100','AAC-100','AAD-100','AAE-100','AAF-100'];
// $letters=generatorLetter($pdo);
// $numbers=100;
// $reference=$letters.'-'.$numbers;
// $array=allreferences($pdo);
// var_dump($array);
// // array_push($array, $reference);
// $all_references=json_encode($array);
// var_dump($array);    

// $letters=generatorLetter($pdo);
//                     $numbers=100;
//                     $reference=$letters.'-'.$numbers;
//                     $array=allreferences($pdo);
//                     array_push($array, $letters);
//                     $all_references=json_encode($array);


// // $sql = "SELECT reference SET all_references=:all_references";


// // $references=allreferences($pdo);
// var_dump($all_references);

            
var_dump($references);
    
?>


                            <!-- <form action="" method="POST">
                            Les tailles disponible : <br>


                                
                                XS <br>
                                <input type="number" name="taille[XS]"  min="0" class="text-danger"><br>
                                S <br>
                                <input type="number" name="taille[S]"  min="0" class="text-danger"><br>
                                M <br>
                                <input type="number" name="taille[M]"  min="0" class="text-danger"><br>
                                L <br>
                                <input type="number" name="taille[L]"  min="0" class="text-danger"><br>
                                XL <br>
                                <input type="number" name="taille[XL]"  min="0" class="text-danger"><br>
                                XXL <br>
                                <input type="number" name="taille[XXL]"  min="0" class="text-danger"><br>
                            
                            
                            <button type="submit" name="submit">ssss</button>
                            
                            </form> -->