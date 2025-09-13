<?php

namespace App\Twig;

use App\Service\NotificationService;
use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class NotificationExtension extends AbstractExtension implements GlobalsInterface
{
    private NotificationService $notificationService;
    private Security $security;
    
    public function __construct(NotificationService $notificationService, Security $security)
    {
        $this->notificationService = $notificationService;
        $this->security = $security;
    }
    
    public function getGlobals(): array
    {
        $globals = [
            'notificationCount' => 0,
            'notifications' => [],
        ];
        
        if ($this->security->getUser()) {
            $globals['notificationCount'] = $this->notificationService->countUnreadNotifications();
            $globals['notifications'] = $this->notificationService->getAllNotifications();
        }
        
        return $globals;
    }
}