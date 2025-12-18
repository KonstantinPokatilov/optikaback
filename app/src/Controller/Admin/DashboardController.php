<?php

namespace App\Controller\Admin;

use App\Entity\Cities;
use App\Entity\Doctors;
use App\Entity\DoctorsSchedule;
use App\Entity\Order;
use App\Entity\Store;
use App\Entity\User;
use App\Security\SecurityRole;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted('ROLE_DOCTOR')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', []);

    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('App')
            ->renderContentMaximized()
            ->renderSidebarMinimized();
    }

    public function configureMenuItems(): iterable
    {
        return [
            MenuItem::section('StoreSection'),
            MenuItem::linkToCrud('Оптики', 'fa fa-store', Store::class)
                ->setPermission(SecurityRole::ROLE_ADMIN->value),

            MenuItem::section('CitiesSection'),
            MenuItem::linkToCrud('Города', 'fa fa-city', Cities::class)
                ->setPermission(SecurityRole::ROLE_ADMIN->value),

            MenuItem::section('DoctorsSection'),
            MenuItem::linkToCrud('Врачи', 'fa fa-user-md', Doctors::class)
                ->setPermission(SecurityRole::ROLE_ADMIN->value),

            MenuItem::section('DoctorsScheduleSection'),
            MenuItem::linkToCrud('Расписание работы врачей', 'fa fa-calendar-alt', DoctorsSchedule::class)
                ->setPermission(SecurityRole::ROLE_ADMIN->value),

            MenuItem::section('Users'),
            MenuItem::linkToCrud('Пользователи', 'fa fa-user', User::class)
                ->setPermission(SecurityRole::ROLE_ADMIN->value),

            MenuItem::section('Orders'),
            MenuItem::linkToCrud('Заказы', 'fa fa-shopping-cart', Order::class),
        ];
    }
}
