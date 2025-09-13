<?php

namespace App\Twig;

use App\Enum\ContentStatus;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class EnumExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('enum_value', [$this, 'getEnumValue']),
        ];
    }

    public function getEnumValue($enum): string
    {
        if ($enum instanceof ContentStatus) {
            return $enum->value;
        }
        
        return (string) $enum;
    }
}
