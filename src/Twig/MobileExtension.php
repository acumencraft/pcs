<?php

namespace App\Twig;

use App\Service\MobileDetectorService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class MobileExtension extends AbstractExtension
{
    private $mobileDetector;
    
    public function __construct(MobileDetectorService $mobileDetector)
    {
        $this->mobileDetector = $mobileDetector;
    }
    
    public function getFunctions(): array
    {
        return [
            new TwigFunction('is_mobile', [$this, 'isMobile']),
            new TwigFunction('is_tablet', [$this, 'isTablet']),
            new TwigFunction('device_type', [$this, 'getDeviceType']),
        ];
    }
    
    public function isMobile(): bool
    {
        return $this->mobileDetector->isMobile();
    }
    
    public function isTablet(): bool
    {
        return $this->mobileDetector->isTablet();
    }
    
    public function getDeviceType(): string
    {
        return $this->mobileDetector->getDeviceType();
    }
}