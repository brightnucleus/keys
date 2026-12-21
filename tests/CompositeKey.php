<?php

declare(strict_types=1);

namespace BrightNucleus\Keys;

final class CompositeKey extends Key
{
    public function __construct($parts)
    {
        $this->data = $parts;
    }
}
