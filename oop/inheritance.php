<?php
class Animal {
    private $name;
    protected $zoti;
    public $ogirligi;

    public function __construct($name, $zoti){
        $this->name = $name;
        $this->zoti = $zoti;
    }
    public function eat(){
        return "Hayvon ovqat yemoqda!<br>";
    }
    public function getName() {
        return $this->name;
    }
}
class Dog extends Animal {
    public function bark(){
        return "Vov Vov <br>";
    }
    public function getZoti(){
        return $this->zoti."<br>";
    }





    
}
$dog = new Dog("Bobik", "Pudel");
echo $dog->eat();
echo $dog->bark();
echo $dog->getName()."<br>";
echo $dog->getZoti();
var_dump($dog);
?>