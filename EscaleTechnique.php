<?php

declare(strict_types=1);

require_once("./Vol.php");

class EscaleTechnique extends Vol
{

    private DateTime $heuresAtterrissage;

    private DateTime $heuresRedecollage;

    /**
     * Default constructor
     */
    public function __construct(
        DateTime $heuresAtterrissage,
        DateTime $heuresRedecollage
    )
    {
        $this->heuresAtterrissage = $heuresAtterrissage;
        $this->heuresRedecollage = $heuresRedecollage;
    }

}
