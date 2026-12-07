
<?php

class Hero{

    Public $namaHero ;
    protected $health;
    protected $jurus;

    public static $jumlah_Hero = 0;
    public function __construct ($namaHero,$jurus,$health){

    $this ->namaHero = $namaHero;
    $this ->health = $health;
    $this ->jurus = $jurus;

    self :: $jumlah_Hero++ ;

    echo "Hero {$this -> namaHero} berhasil dibuat.<br>";
    }

    public function __destruct () {
        echo "objek hero {$this -> namaHero} telah dihapus.<br>";
    }
    
    public function gunakanJurus() {

        echo $this ->namaHero . ($this->health) . " gunakan jurus " . $this->jurus. "<br>";
    }

    public function tampilkanData (){
        echo "Nama Hero: ".$this -> namaHero."<br>";
        echo "Health   : ".$this -> health."<br>";
        echo "Jurus    : ".$this -> jurus."<br>";
    }
    public static function getjumlah_Hero(){
        return self::$jumlah_Hero;
    }
}

class Hero1 extends Hero {

    public function tampilkaninfoHero1(){
        echo "<b> Informasi Hero1 </b> <br>";
        echo "Nama Hero : ".$this -> namaHero."<br>";
        echo "health : ". $this -> health."<br>";
        echo "Jurus : ". $this -> jurus. "<br>";
    $this -> gunakanJurus();
    }
}

$Hero1 = new Hero1 ("johnson","tabrak",100);

$Hero2 = new Hero ("melissa","santet",100);
$Hero3 = new Hero ("yuzhong","naga",100);

    echo"<hr>";

$Hero1 -> tampilkanInfoHero1 ();

echo "<hr>";

$Hero1 -> gunakanJurus();
$Hero2 -> gunakanJurus();
$Hero3 -> gunakanJurus();

echo "<hr>";

echo "Nama Hero1: " . $Hero1 -> namaHero . "<br>";
echo "<hr>";
echo "Total Hero yang berhasil dibuat:" . Hero::getjumlah_Hero(). "hero. <br>";
echo "<hr>";

unset ($Hero1);
if (isset ($Hero1)){
    echo "objek masih ada dimemori.<br>";
}
?>