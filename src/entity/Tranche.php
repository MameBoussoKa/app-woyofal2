<?php

namespace App\Entity;

class Tranche 
{
    private int $id;
    private string $libelle;
    private int $minKw;
    private int $maxKw;
    private float $prixKw;

    public function __construct(int $id = 0, string $libelle = '', int $minKw = 0, int $maxKw = 0, float $prixKw = 0.0)
    {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->minKw = $minKw;
        $this->maxKw = $maxKw;
        $this->prixKw = $prixKw;
    }

    public function __toString()
    {
        return sprintf(
            'Tranche [id=%d, libelle=%s, minKw=%d, maxKw=%d, prixKw=%.2f]',
            $this->id,
            $this->libelle,
            $this->minKw,
            $this->maxKw,
            $this->prixKw
        );
    }

    public function toObject(): Tranche
    {
        $tranche = new Tranche();
        $tranche->setId($this->id);
        $tranche->setLibelle($this->libelle);
        $tranche->setMinKw($this->minKw);
        $tranche->setMaxKw($this->maxKw);
        $tranche->setPrixKw($this->prixKw);

        return $tranche;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'libelle' => $this->libelle,
            'minKw' => $this->minKw,
            'maxKw' => $this->maxKw,
            'prixKw' => $this->prixKw,
        ];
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
     * Get the value of libelle
     */ 
    public function getLibelle()
    {
        return $this->libelle;
    }

    /**
     * Set the value of libelle
     *
     * @return  self
     */ 
    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get the value of minKw
     */ 
    public function getMinKw()
    {
        return $this->minKw;
    }

    /**
     * Set the value of minKw
     *
     * @return  self
     */ 
    public function setMinKw($minKw)
    {
        $this->minKw = $minKw;

        return $this;
    }

    /**
     * Get the value of maxKw
     */ 
    public function getMaxKw()
    {
        return $this->maxKw;
    }

    /**
     * Set the value of maxKw
     *
     * @return  self
     */ 
    public function setMaxKw($maxKw)
    {
        $this->maxKw = $maxKw;

        return $this;
    }

    /**
     * Get the value of prixKw
     */ 
    public function getPrixKw()
    {
        return $this->prixKw;
    }

    /**
     * Set the value of prixKw
     *
     * @return  self
     */ 
    public function setPrixKw($prixKw)
    {
        $this->prixKw = $prixKw;

        return $this;
    }
}