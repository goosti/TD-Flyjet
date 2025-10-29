<?php

declare(strict_types=1);


class Client
{

    private string $nom;

    private string $prenom;

    private int $nbPersonne;

    /**
     * Default constructor
     */
    public function __construct(
        string $nom,
        string $prenom,
        int $nbPersonne
    )
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->nbPersonne = $nbPersonne;
    }

}
