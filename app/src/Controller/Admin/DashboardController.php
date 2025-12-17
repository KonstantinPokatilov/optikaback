<?php

namespace App\Controller\Admin;

use App\Entity\Cities;
use App\Entity\Doctors;
use App\Entity\DoctorsSchedule;
use App\Entity\Order;
use App\Entity\Store;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
    ) {
    }

    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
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
            MenuItem::linkToCrud('Оптики', 'fa fa-store', Store::class),

            MenuItem::section('CitiesSection'),
            MenuItem::linkToCrud('Города', 'fa fa-city', Cities::class),

            MenuItem::section('DoctorsSection'),
            MenuItem::linkToCrud('Врачи', 'fa fa-user-md', Doctors::class),

            MenuItem::section('DoctorsScheduleSection'),
            MenuItem::linkToCrud('Расписание работы врачей', 'fa fa-calendar-alt', DoctorsSchedule::class),

            MenuItem::section('Users'),
            MenuItem::linkToCrud('Пользователи', 'fa fa-user', User::class),

            MenuItem::section('Orders'),
            MenuItem::linkToCrud('Заказы', 'fa fa-shopping-cart', Order::class),
        ];
    }
}
