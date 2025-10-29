<?php

declare(strict_types=1);

require_once("./Vol.php");

class Aeroport extends Vol
{

    private string $aeroDep;

    private string $aeroFin;

    private DateTime $creneauxDep;

    private DateTime $creneauxArr;

    private int $metropole;

    /**
     * Default constructor
     */
    public function __construct(
        string $aeroDep,
        string $aeroFin,
        DateTime $creneauxDep,
        DateTime $creneauxArr,
        int $metropole
    )
    {
        $this->aeroDep = $aeroDep;
        $this->aeroFin = $aeroFin;
        $this->creneauxDep = $creneauxDep;
        $this->creneauxArr = $creneauxArr;
        $this->metropole = $metropole;
    }


    /**
     * Get the value of aeroDep
     */ 
    public function getAeroDep()
    {
        return $this->aeroDep;
    }

    /**
     * Set the value of aeroDep
     *
     * @return  self
     */ 
    public function setAeroDep($aeroDep)
    {
        $this->aeroDep = $aeroDep;

        return $this;
    }

    /**
     * Get the value of aeroFin
     */ 
    public function getAeroFin()
    {
        return $this->aeroFin;
    }

    /**
     * Set the value of aeroFin
     *
     * @return  self
     */ 
    public function setAeroFin($aeroFin)
    {
        $this->aeroFin = $aeroFin;

        return $this;
    }

    /**
     * Get the value of creneauxDep
     */ 
    public function getCreneauxDep()
    {
        return $this->creneauxDep;
    }

    /**
     * Set the value of creneauxDep
     *
     * @return  self
     */ 
    public function setCreneauxDep($creneauxDep)
    {
        $this->creneauxDep = $creneauxDep;

        return $this;
    }

    /**
     * Get the value of creneauxArr
     */ 
    public function getCreneauxArr()
    {
        return $this->creneauxArr;
    }

    /**
     * Set the value of creneauxArr
     *
     * @return  self
     */ 
    public function setCreneauxArr($creneauxArr)
    {
        $this->creneauxArr = $creneauxArr;

        return $this;
    }

    /**
     * Get the value of metropole
     */ 
    public function getMetropole()
    {
        return $this->metropole;
    }

    /**
     * Set the value of metropole
     *
     * @return  self
     */ 
    public function setMetropole($metropole)
    {
        $this->metropole = $metropole;

        return $this;
    }
}
