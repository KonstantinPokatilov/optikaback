<?php

namespace App\Controller\Admin;

use App\Entity\Doctors;
use App\Entity\Order;
use App\Security\SecurityRole;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TimeField;

class OrderCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Order::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->onlyOnIndex(),
            AssociationField::new('client')
                ->setLabel('Клиент'),
            AssociationField::new('doctor')
                ->setLabel('Врач'),
            DateField::new('date')
                ->setLabel('Дата')
                ->setFormat('dd.MM.yyyy')
                ->renderAsNativeWidget(true),
            TimeField::new('time')
                ->setLabel('Время приема')
                ->setFormat('HH:mm')
                ->renderAsNativeWidget(true),
            DateTimeField::new('createdAt')
                ->setLabel('Дата создания')
                ->setFormat('dd.MM.yyyy HH:mm')
                ->onlyOnIndex()
                ->setPermission(SecurityRole::ROLE_ADMIN->value),
        ];
    }
}
