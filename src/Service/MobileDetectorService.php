<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class MobileDetectorService
{
    private $requestStack;
    
    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }
    
    public function isMobile(): bool
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return false;
        }
        
        $userAgent = $request->headers->get('User-Agent');
        if (!$userAgent) {
            return false;
        }
        
        // Basic mobile detection - can be enhanced with more patterns
        $mobilePatterns = [
            'Android',
            'webOS',
            'iPhone',
            'iPad',
            'iPod',
            'BlackBerry',
            'IEMobile',
            'Opera Mini',
            'Mobile',
            'Mobi'
        ];
        
        foreach ($mobilePatterns as $pattern) {
            if (stripos($userAgent, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    public function isTablet(): bool
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return false;
        }
        
        $userAgent = $request->headers->get('User-Agent');
        if (!$userAgent) {
            return false;
        }
        
        // Basic tablet detection
        $tabletPatterns = [
            'iPad',
            'Android(?!.*Mobile)', // Android tablets have 'Android' but not 'Mobile'
            'Tablet'
        ];
        
        foreach ($tabletPatterns as $pattern) {
            if (preg_match('/' . $pattern . '/i', $userAgent)) {
                return true;
            }
        }
        
        return false;
    }
    
    public function getDeviceType(): string
    {
        if ($this->isTablet()) {
            return 'tablet';
        } elseif ($this->isMobile()) {
            return 'mobile';
        } else {
            return 'desktop';
        }
    }
}