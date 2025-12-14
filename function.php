<?php

Session_start();
function connexion(){
    
    try{
    
        $pdo= new PDO('mysql:host=localhost;dbname=shop;port=3306;charset=utf8','root','');
        return $pdo;
    
    }
    catch(Exception $e )
    {
        die('Erreur de la connexion a la base de donne' . $e->getMessage());
        echo 'sorry there is a problem';
        
    }
    
}


function frtoUsDate(){
    $now = new DateTime();
    $dt=$now->format('Y-m-d');
    return $dt;
}


function frtoUsTime(){
$heure =       date('H')+2;
$min  =        date('i');
$second =      date('s');
$heure = $heure.':'.$min.':'.$second;
return $heure;
}

function ustoFrDate($donnees){
    $format_us = $donnees['date_creation'];
    $format_fr = implode('-',array_reverse  (explode('-',$format_us)));
    echo $format_fr;
}


function unSetsession(){
    unset($_SESSION['pseudo_noor']);
    unset($_SESSION['is_admin_noor']);
    unset($_SESSION['id_client_noor']);
}

function resetArticle(){
    unset($_SESSION['sous_categorie']);
    unset($_SESSION['categorie']);
}

function echoInselect(){
    if(isset($_POST['sous_categorie']))
       { 
         if($_GET['sous_categorie']=='this.value'){
            echo 'selected';
               }
          }
}


function promotion($donnees){
    $pro=100-$donnees['pourcentage'];
    $prixpro=ceil(($donnees['prix'] *$pro/100));
    echo '<span style="text-decoration: line-through;">'.$donnees['prix'].' €</span><br>';
    echo '<span style="color:red">'.$prixpro.' €</span>';
}


function prixPromotion($donnees){
    $pro=100-$donnees['pourcentage'];
    $prixpro=ceil(($donnees['prix'] *$pro/100));
    return $prixpro ;

}

function tailleNombre($taille){
    $str='';
    foreach($taille as $key => $value){
        $str.=$key.':'.$value.' ';
    }
    return $str;
}

function letters($pdo){

    $sql='SELECT * FROM reference';
    $requete = $pdo->query($sql);
    $donnees = $requete->fetch();
    $letters=$donnees['last_letter'];
    return $letters;
}


function generatorLetter($pdo){
    $sql='SELECT * FROM reference';
    $requete = $pdo->query($sql);
    $donnees = $requete->fetch();
    $letter=$donnees['last_letter'];
    $third=substr($letter, -1);
    $second=substr($letter, -2,1);
    $first=substr($letter, -3,1);
    
//generation des lettres commence : 
    if(ord($third)<89){
        $newletters=$first.$second.chr(ord($third)+1);
        return $newletters;
    }
    else if(ord($second)<89){
        $newletters=$first.chr(ord($second)+1).$third;
        return $newletters;
    }
    else if(ord($first)<89){
        $newletters=chr(ord($first)+1).$second.$third;
        return $newletters;
    }
    

}

function generatorNumber($pdo){
    $sql='SELECT * FROM reference';
    $requete = $pdo->query($sql);
    $donnees = $requete->fetch();
    return $donnees['last_number']+1;
}

function allreferences($pdo){
    $sql='SELECT all_references FROM reference';
    $requete = $pdo->query($sql);
    $donnees = $requete->fetch();
    $array=json_decode($donnees['all_references']) ;
    return $array;
}

function panier($pdo){

    $id_client=$_SESSION['id_client_noor'];
    $sql="SELECT  sum(nombre) AS s FROM panier WHERE id_user=:id_user";
    $requete = $pdo->prepare($sql);
    $requete->execute(array(
        'id_user'=>$id_client
        ));
        if($requete)
        {
            $donnees = $requete->fetch();
            // var_dump($donnees);
            $nombre_article=(int)$donnees['s'];
            return $nombre_article.' article(s)';
        }
}


function contre($nouvaute){
    if($nouvaute==1){
        echo 0;
    }
    else {
        echo 1;
    }
}
function references($pdo){

    $references=array();

    $sql_taille = "SELECT reference FROM article ";
    $requete_taille = $pdo->query($sql_taille);
    ;
    while($donnees2 = $requete_taille->fetch()){
        $references[]= $donnees2['reference'];
    }
    return $references;

}
$femme=['Chemises','T-shirt','Robe','Veste','Pantalon','Jupes','Jean','Short'];
$homme=['Chemises','T-shirt','Veste','Pantalon','Jean'];
$acc=['Bracelet','Ceinture','Montre','Sac'];

$taille1=['Chemises','T-shirt','Robe','Veste'];
$taille2=['Pantalon','Jupes','Jean'];
$taille3=['Bracelet','Ceinture','Montre','Sac'];


?>