<?php

namespace App\Config\EasyAdmin;

use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Controller\DashboardControllerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

trait AdminConfigTrait
{
    public function configureAssets(): Assets
    {
        return Assets::new()
            // Bootstrap CSS
            ->addCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css')
            // Bootstrap Icons
            ->addCssFile('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css')
            // Google Fonts - Noto Sans Georgian
            ->addCssFile('https://fonts.googleapis.com/css2?family=Noto+Sans+Georgian:wght@300;400;500;600;700&display=swap')
            // Custom styles
            ->addCssFile('assets/css/style.css')
            ->addCssFile('assets/css/admin.css')
            // Bootstrap JS
            ->addJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js')
            // Custom JavaScript
            ->addJsFile('assets/js/admin.js');
    }
}
