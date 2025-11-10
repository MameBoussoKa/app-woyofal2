<?php

namespace App\Entity;

class ConsoMensuelle
{
    private int $id;
    private Compteur $compteur;
    private string $mois; // Format "YYYY-MM"
    private float $totalKw;
    private ?\DateTime $updatedAt;

    public function __construct(int $id = 0, string $mois = '', float $totalKw = 0.0, ?\DateTime $updatedAt = null)
    {
        $this->id = $id;
        $this->compteur = new Compteur();
        $this->mois = $mois;
        $this->totalKw = $totalKw;
        $this->updatedAt = $updatedAt;
    }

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
     * Get the value of mois
     */ 
    public function getMois()
    {
        return $this->mois;
    }

    /**
     * Set the value of mois
     *
     * @return  self
     */ 
    public function setMois($mois)
    {
        $this->mois = $mois;

        return $this;
    }

    /**
     * Get the value of totalKw
     */ 
    public function getTotalKw()
    {
        return $this->totalKw;
    }

    /**
     * Set the value of totalKw
     *
     * @return  self
     */ 
    public function setTotalKw($totalKw)
    {
        $this->totalKw = $totalKw;

        return $this;
    }

    /**
     * Get the value of updatedAt
     */ 
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * Set the value of updatedAt
     *
     * @return  self
     */ 
    public function setUpdatedAt($updatedAt)
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}