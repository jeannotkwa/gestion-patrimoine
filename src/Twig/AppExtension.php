<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('keys', [$this, 'getKeys']),
            new TwigFilter('values', [$this, 'getValues']),
        ];
    }

    public function getKeys($array)
    {
        if (!is_array($array)) {
            return [];
        }
        return array_keys($array);
    }

    public function getValues($array)
    {
        if (!is_array($array)) {
            return [];
        }
        return array_values($array);
    }
}
