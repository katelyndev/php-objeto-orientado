<?php 
require_once('Pessoa.php');
Class Professor extends Pessoa {

    private $especialidade;
    private $salario;

    public function setEspecialidade($especialidade){ $this->especialidade = $especialidade; }
    public function getEspecialidade(){return $this->especialidade; }
    public function setSalario($salario){$this->salario = $salario;}
    public function getSalario(){ return $this->salario; }

    public function receberAumento($valor){
    $this->setSalario($this->getSalario() + $valor);
        echo '<p>Recebeu um aumento de '.$valor.' e agora passa a ter um salário de '.$this->getSalario().'.';
 }

    public function apresentar(){
        echo 'Olá eu chamo-me '.$this->getNome().', tenho '.$this->getIdade().' anos e sou professor(a) de '.$this->getEspecialidade().'.';
 }
}

?>