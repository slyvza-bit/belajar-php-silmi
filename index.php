<?php
class Hero{
    public $namaHero;
    public $attackPower;
    public $health;

    public function gunakanJurus ($tabrak){
        return $tabrak;
    }
    public function serang ($musuh){
        return $musuh;
    }
    public function terimaSerangan ($damage){
        return $damage;
    }
}

$hero1 = New Hero;
$hero1 -> namaHero = "Johnson";
$hero1 -> attackPower = 25;
$hero1 -> health = 100;

echo  $hero1 -> gunakanJurus ("tabrak");
echo  $hero1 -> serang ("musuh");
echo  $hero1 -> terimaSerangan ("damage");

?>