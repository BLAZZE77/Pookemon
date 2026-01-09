<?php
    include_once('PokemonEngine.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
                                    
        $Grenousse = new pokemon ('Grenousse',56,40,1,41,"Il protège son corps en l’entourant d’une mousse délicate. Malgré son apparente insouciance, ce Pokémon est en fait constamment à l’affût.");
        $Grenousse->pokedex();
        $Salameche = new pokemon ('Salamèche',52,43,5,39,"La flamme sur la queue de Salamèche représente son énergie vitale. Elle brûle plus fort quand ce dernier est en pleine forme.");
        
         arene($Grenousse, $Salameche);
    ?>
    

</body>
</html>