<?php
class pokemon {
    public $name;
    private $attaque;
    private $defense;
    private $lvl;
    private $pv;
    private $descri;
    private $stat;
    public $ko;
    private $speed;

    public function __construct($name,$speed,$attaque,$defense,$lvl,$pv,$descri) {
        $this->name = $name;
        $this->lvl = $lvl;
        $this->attaque = $attaque;
        $this->defense = $defense;
        $this->pv = $pv;
        $this->descri = $descri;
        $this->ko = false;
        $this->speed = $speed;
    }

    public function pokedex(){
        echo "<p>".$this->name."</p>";
        echo "<p>Point de vie : ".$this->pv."</p>";
        echo "<p>Attaque : ".$this->attaque."</p>";
        echo "<p>Description du pokemon : </p>";
        echo  "<p>".$this->descri."</p>";
    }

    public function hit(Pokemon $target){
        $damage = ($this->attaque * $this->lvl) / 50;
        $crit = false;
        if (rand(1, 100) <= 10) {
            $damage *= 1.5;
            $crit = true;
        }
        $damage = round($damage);
        $target->takeDamage($damage);
        
        return [
            'attacker' => $this->name,
            'damage' => $damage,
            'crit' => $crit,
            'target' => $target->name 
        ];
    }
    
    public function takeDamage($damage){  

       $reducedDamage = $damage * (100 / (100 + $this->defense));
       $reducedDamage = max (1, round($reducedDamage));
    $this->pv -= $reducedDamage;
    if ($this->pv <= 0) {
        $this->pv = 0;
        $this->ko = true;
    }


    echo "<p>".$this->name. " a pris ".$reducedDamage." de dégat</p>" ;
    echo "<p>".$this->name. " a ".$this->pv." Point de vie </p>";
    
    }

    
}

function arene($pokemon1, $pokemon2) {
    echo "<b>DUEL!</b><br>";

    while(!$pokemon1->ko && !$pokemon2->ko) {


        $result = $pokemon1->hit($pokemon2);
        echo "{$result['attacker']} attaque {$result['target']} et inflige {$result['damage']} PV !<br>";
        if($pokemon2->ko) {
            echo "<b>{$pokemon2->name} est KO ! {$pokemon1->name} gagne !</b><br>";
            break;
        }
        $result = $pokemon2->hit($pokemon1);
        echo "{$result['attacker']} attaque {$result['target']} et inflige {$result['damage']} PV !<br>";
        if($pokemon1->ko) {
            echo "<h1>{$pokemon1->name} est KO ! {$pokemon2->name} gagne !<h1>";
            break;
        }
    }


}

?>