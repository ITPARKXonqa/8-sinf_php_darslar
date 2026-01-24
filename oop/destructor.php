<?php
class Mevalar{
    private $nomi;
    private $yosh;
    public $rangi;
    
    public function __construct($nomi, $rangi){
        $this->nomi = $nomi;
        $this->rangi = $rangi;
    }
    public function __destruct(){
        echo "Destructor ishga tushdi";
    }
    public function nominiKirit($nomi)  {
        if($nomi)
        $this->nomi = $nomi;
    }
    public function nominiOlish() {
        return $this->nomi;
    }
    public function yoshniKirit($yosh)  {
        if($yosh < 0){
            echo "Yoshni qiymati noldan kichik bo'lmasligi kerak";
        } else {
            $this->yosh = $yosh;
        }
    }
    public function yoshniOlish()  {
        return $this->yosh;
    }
}

$olma = new Mevalar('Olma', "qizil");
$olma->yoshniKirit(15);
echo "<br>";
$olma->nominiKirit("olcha");
echo $olma->nominiOlish()."<br>";
echo $olma->yoshniOlish()."<br>";
?>