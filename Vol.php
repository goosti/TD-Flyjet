<?php

declare(strict_types=1);


class Vol extends EscaleTechnique
{

    private string $type;

    private string $destination;

    private bool $reservations;

    /**
     * Default constructor
     */
    public function __construct(
        string $type,
        string $destination,
        bool $reservations
    )
    {
        $this->type = $type;
        $this->destination = $destination;
        $this->reservations = $reservations;
    }

}
