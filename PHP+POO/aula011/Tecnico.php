<?php 
require_once('Aluno.php');

Class Tecnico extends Aluno {
 private $registroProfissional;

 public function setRegistroProfissional($registroProfissional){$this->registroProfissional = $registroProfissional; }
 public function getRegistroProfissional(){ return $this->registroProfissional; }

 public function praticar(){
  echo '<p>Agora estou praticando...</p>';
 }

 public function apresentar(){
  echo 'Olá eu chamo-me '.$this->getNome().', tenho '.$this->getIdade().' anos e sou aluno técnico.';
 }
}
?>