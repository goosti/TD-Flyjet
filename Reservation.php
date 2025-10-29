<?php

declare(strict_types=1);


class Reservation
{

    private int $IdVol;

    private int $IdClient;

    /**
     * Default constructor
     */
    public function __construct(
        int $IdVol,
        int $IdClient
    )
    {
        $this->IdVol = $IdVol;
        $this->IdClient = $IdClient;
    }

    /**
     * @return bool
     */
    private function Annulation(): bool
    {
        // TODO implement here
        return false;
    }

    /**
     * @return bool
     */
    private function Confirmation(): bool
    {
        // TODO implement here
        return false;
    }

}
