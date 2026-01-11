<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document2</title>
</head>
<body>
    <form action="" method="post">
        <div>
            <label for="">Entrez le nombre</label>   
            <input type="text" name="nb"> 
            <button type="submit" name="btn1">Afficher la table</button>  
            <!--<button type="submit" name="btn2">test</button> -->
        </div>
    </form>
<?php
//Variables super globales Ex : $_POST, $GET, $_SESSION, etc
    if(isset($_POST['btn1'])){
        $nombre = $_POST['nb']; //Permet de récuperer la valeur saisie dans le champ de name='nb'
        table_mult($nombre);
    }
//Création de la fonction
    function table_mult($x){
        if ($x > 0) {
            echo "<div>Table de multiplication de $x</div>";
            for ($i=1; $i <= 10; $i++) { 
                echo"$x*$i =".$x*$i. "<br>";
            }    
        }
    }
//Appel de la fonction
   // table_mult(5);

?>
</body>
</html>