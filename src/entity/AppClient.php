<?php

namespace App\Entity;

class AppClient
{
    private int $id;
    private string $name;
    private string $clientId;
    private string $clientSecret;

    public function __construct(int $id=0, string $name='', string $clientId='', string $clientSecret='')
    {
        $this->id = $id;
        $this->name = $name;
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
    }

    public function __toString(): string
    {
        return sprintf(
            'AppClient [id=%d, name=%s, clientId=%s, clientSecret=%s]',
            $this->id,
            $this->name,
            $this->clientId,
            $this->clientSecret
        );
    }

    public function toObject(array $data): AppClient 
    {
        $this->id = $data['id'] ?? 0;
        $this->name = $data['name'] ?? '';
        $this->clientId = $data['clientId'] ?? '';
        $this->clientSecret = $data['clientSecret'] ?? '';

        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'clientId' => $this->clientId,
            'clientSecret' => $this->clientSecret,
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
     * Get the value of name
     */ 
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */ 
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get the value of clientId
     */ 
    public function getClientId()
    {
        return $this->clientId;
    }

    /**
     * Set the value of clientId
     *
     * @return  self
     */ 
    public function setClientId($clientId)
    {
        $this->clientId = $clientId;

        return $this;
    }

    /**
     * Get the value of clientSecret
     */ 
    public function getClientSecret()
    {
        return $this->clientSecret;
    }

    /**
     * Set the value of clientSecret
     *
     * @return  self
     */ 
    public function setClientSecret($clientSecret)
    {
        $this->clientSecret = $clientSecret;

        return $this;
    }
}