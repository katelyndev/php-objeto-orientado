<?php 
require_once 'AcoesVideo.php';
class Video implements AcoesVideo {
    private $titulo;
    private $avaliacao;
    private $viwes;
    private $curtidas;
    private $reproduzindo;

    public function __construct($titulo) {
        $this->titulo = $titulo;
        $this->avaliacao = 1;
        $this->viwes = 0;
        $this->curtidas = 0;
        $this->reproduzindo = false;
    }

    public function getTitulo(){
        return $this->titulo;
    }

    public function getAvaliacao(){
        return $this->avaliacao;
    }

    public function getCurtidas(){
        return $this->curtidas;
    }

    public function getViwes(){
        return $this->viwes;
    }

    public function getReproduzindo(){
        return $this->reproduzindo;
    }

    public function setTitulo($titulo){
        $this->titulo = $titulo;
    }

    public function setAvaliacao($avaliacao){
        // $media = 0;
        $media = ($this->avaliacao + $avaliacao)/$this->viwes;
        $this->avaliacao = $avaliacao;
    }

    public function setViwes($viwes){
        $this->viwes = $viwes;
    }

    public function setCurtidas($curtidas){
        $this->curtidas = $curtidas;
    }

    public function setReproduzindo($reproduzindo){
        $this->reproduzindo = $reproduzindo;
    }

    public function like(){
        $this->curtidas ++;
    }

    public function pause(){
        $this->reproduzindo = false;
    }

    public function play(){
        $this->reproduzindo = true;
    }
}
?>