<?php

namespace App\Entity;

use DateTime;

class Achat
{
    private int $id;
    private Compteur $compteur;
    private float $montant;
    private float $nbreKw;
    private string $codeRecharge;
    private string $reference;
    private Tranche $tranche;
    // private float $prixKw;
    private ?\DateTime $dateAchat=null;

    public function __construct(int $id = 0, float $montant = 0.0, float $nbreKw = 0.0, string $codeRecharge = '', string $reference = '', ?DateTime $dateAchat = null)
    {
        $this->id = $id;
        $this->compteur = new Compteur();
        $this->montant = $montant;
        $this->nbreKw = $nbreKw;
        $this->codeRecharge = $codeRecharge;
        $this->reference = $reference;
        $this->tranche = new Tranche();
        $this->dateAchat = $dateAchat;
    }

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
     * Get the value of compteur
     */ 
    public function getCompteur()
    {
        return $this->compteur;
    }

    /**
     * Set the value of compteur
     *
     * @return  self
     */ 
    public function setCompteur($compteur)
    {
        $this->compteur = $compteur;

        return $this;
    }

    /**
     * Get the value of montant
     */ 
    public function getMontant()
    {
        return $this->montant;
    }

    /**
     * Set the value of montant
     *
     * @return  self
     */ 
    public function setMontant($montant)
    {
        $this->montant = $montant;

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
     * Get the value of reference
     */ 
    public function getReference()
    {
        return $this->reference;
    }

    /**
     * Set the value of reference
     *
     * @return  self
     */ 
    public function setReference($reference)
    {
        $this->reference = $reference;

        return $this;
    }

    /**
     * Get the value of tranche
     */ 
    public function getTranche()
    {
        return $this->tranche;
    }

    /**
     * Set the value of tranche
     *
     * @return  self
     */ 
    public function setTranche($tranche)
    {
        $this->tranche = $tranche;

        return $this;
    }

    /**
     * Get the value of dateAchat
     */ 
    public function getDateAchat()
    {
        return $this->dateAchat;
    }

    /**
     * Set the value of dateAchat
     *
     * @return  self
     */ 
    public function setDateAchat($dateAchat)
    {
        $this->dateAchat = $dateAchat;

        return $this;
    }
}
