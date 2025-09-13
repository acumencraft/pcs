<?php

namespace App\Service;

use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class ContentApprovalHelper
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    /**
     * Generate special URLs for content approval that don't conflict with frontend routes
     */
    public function generateEntityUrl(string $entityClass, int $entityId = null, string $action = Action::INDEX): string
    {
        return $this->adminUrlGenerator
            ->setController('App\\Controller\\Admin\\' . $this->getControllerNameFromEntity($entityClass) . 'CrudController')
            ->setAction($action)
            ->setEntityId($entityId)
            ->generateUrl();
    }

    private function getControllerNameFromEntity(string $entityClass): string
    {
        $parts = explode('\\', $entityClass);
        return end($parts);
    }
}
