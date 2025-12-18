<?php

namespace App\Controller\Admin;

use App\Entity\Cities;
use Dom\Text;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class CitiesCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Cities::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            FormField::addTab('Основная информация'),
            IdField::new('id')
                ->onlyOnIndex(),
            TextField::new('name')
                ->setLabel('Наименование'),

            FormField::addTab('Дополнительная информация'),
            TextField::new('code')
                ->setLabel('Код города'),
        ];
    }
}
