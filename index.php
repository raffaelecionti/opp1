 <?php

 class Company {
    public $name;
    public $location;
    public $tot_employees;
    public static $avg_salary = 1500;
    public static $total = 0;

    public function __construct($nome,$sede,$dipendenti){
        $this->name = $nome;
        $this->location = $sede;
        $this->tot_employees = $dipendenti;

    }

    public function checkIfGreater($int1,$int2){
        if($int1 > $int2){
            return true;
        }
        return false;
    }

    public function printCheckEmployees($num= 0){
        if($this->checkIfGreater($this->tot_employees,$num)){
            echo "l'azienda $this->name con sede in $this->location ha piu di $this->tot_employees dipendenti. \n";
        }else{
            echo "l'azienda $this->name con sede in $this->location non ha abbastanza dipendenti. \n";
        } 
    }

    public function calculateAnnualCost($int) {
        return $this->tot_employees * (self::$avg_salary * $int);
    }

    public function printCalculatedAnnualCost($month = 12){
        echo "----- $this->name  ----- \n";
        echo "il costo annuale dell ufficio $this->name e di " . $this->calculateAnnualCost($month) . " euro \n";
    }

    public function calculatedProgressiveCost($month = 12){
return self::$total += $this->calculateAnnualCost($month);
    }

    public static function printCalculatedFinalCost(){
        echo "la holding ha un costo totale di:" . self::$total . " euro \n";
    } 
}

$company1 = new Company("aulab","italia", 50);
$company1->printCheckEmployees();
$company2->printCheckEmployees();

//$company1->printCalculatedAnnualCost();
$company2 = new Company ("nintendo","giappone", 5);
$company2->calculatedProgressiveCost();
$company1->calculatedProgressiveCost();
Company::printCalculatedFinalCost();



