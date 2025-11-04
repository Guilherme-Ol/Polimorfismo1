<?php

require_once("Ingresso.php");

class IngressoVip extends Ingresso{
    private float $valoradd;


    public function getValorTotal(){
      
        return $this->getValor() + $this->getValoradd();

    }



    /**
     * Get the value of valoradd
     */
    public function getValoradd(): float
    {
        return $this->valoradd;
    }

    /**
     * Set the value of valoradd
     */
    public function setValoradd(float $valoradd): self
    {
        $this->valoradd = $valoradd;

        return $this;
    }
}