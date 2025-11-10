<?php

namespace App\Entity;

class Log
{
    private int $id;
    private string $ip;
    private ?string $localisation;
    private Statut $statut;
    private string $numeroCompteur;
    private string $codeRecharge;
    private float $nbreKw;
    private \DateTime $dateHeure;

    // Getters/Setters...

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of ip
     */ 
    public function getIp()
    {
        return $this->ip;
    }

    /**
     * Set the value of ip
     *
     * @return  self
     */ 
    public function setIp($ip)
    {
        $this->ip = $ip;

        return $this;
    }

    /**
     * Get the value of localisation
     */ 
    public function getLocalisation()
    {
        return $this->localisation;
    }

    /**
     * Set the value of localisation
     *
     * @return  self
     */ 
    public function setLocalisation($localisation)
    {
        $this->localisation = $localisation;

        return $this;
    }

    /**
     * Get the value of statut
     */ 
    public function getStatut()
    {
        return $this->statut;
    }

    /**
     * Set the value of statut
     *
     * @return  self
     */ 
    public function setStatut($statut)
    {
        $this->statut = $statut;

        return $this;
    }

    /**
     * Get the value of numeroCompteur
     */ 
    public function getNumeroCompteur()
    {
        return $this->numeroCompteur;
    }

    /**
     * Set the value of numeroCompteur
     *
     * @return  self
     */ 
    public function setNumeroCompteur($numeroCompteur)
    {
        $this->numeroCompteur = $numeroCompteur;

        return $this;
    }

    /**
     * Get the value of codeRecharge
     */ 
    public function getCodeRecharge()
    {
        return $this->codeRecharge;
    }

    /**
     * Set the value of codeRecharge
     *
     * @return  self
     */ 
    public function setCodeRecharge($codeRecharge)
    {
        $this->codeRecharge = $codeRecharge;

        return $this;
    }

    /**
     * Get the value of nbreKw
     */ 
    public function getNbreKw()
    {
        return $this->nbreKw;
    }

    /**
     * Set the value of nbreKw
     *
     * @return  self
     */ 
    public function setNbreKw($nbreKw)
    {
        $this->nbreKw = $nbreKw;

        return $this;
    }

    /**
     * Get the value of dateHeure
     */ 
    public function getDateHeure()
    {
        return $this->dateHeure;
    }

    /**
     * Set the value of dateHeure
     *
     * @return  self
     */ 
    public function setDateHeure($dateHeure)
    {
        $this->dateHeure = $dateHeure;

        return $this;
    }
}