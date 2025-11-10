<?php

namespace App\Entity;

class Compteur
{
    private int $id;
    private string $numeroCompteur;
    private Client $client;
    private array $achats = [];

    public function __construct(int $id=0, string $numeroCompteur='')
    {
        $this->id = $id;
        $this->numeroCompteur = $numeroCompteur;
        $this->client = new Client();
    }

    public function __toString()
    {
        return sprintf(
            'Compteur [id=%d, numeroCompteur=%s, client=%s]',
            $this->id,
            $this->numeroCompteur,
            $this->client
        );
    }

    public function toObject(): Compteur
    {
        $compteur = new Compteur();
        $compteur->setId($this->id);
        $compteur->setNumeroCompteur($this->numeroCompteur);
        $compteur->setClient($this->client);

        return $compteur;
    }
   
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'numeroCompteur' => $this->numeroCompteur,
            'client' => $this->client->toArray(),
        ];
    }

    /**
     * Get the value of client
     */ 
    public function getClient()
    {
        return $this->client;
    }

    /**
     * Set the value of client
     *
     * @return  self
     */ 
    public function setClient($client)
    {
        $this->client = $client;

        return $this;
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
     * Get the value of achats
     */ 
    public function getAchats()
    {
        return $this->achats;
    }

    /**
     * Set the value of achats
     *
     * @return  self
     */ 
    public function addAchat(Achat $achat)
    {
        $this->achats[] = $achat;

        return $this;
    }
}