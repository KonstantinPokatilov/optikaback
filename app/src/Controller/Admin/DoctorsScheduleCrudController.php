<?php

namespace App\Controller\Admin;

use App\Entity\DoctorsSchedule;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class DoctorsScheduleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return DoctorsSchedule::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->onlyOnIndex(),
            AssociationField::new('store')
                ->setLabel('Оптика'),
            AssociationField::new('doctor')
                ->setLabel('Врач'),
            BooleanField::new('selected')
                ->setLabel('Активность'),
            TextField::new('schedule')
                ->setLabel('Расписание')
        ];
    }
}
