<?php

namespace App\Controller\Admin;

use App\Entity\Store;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class StoreCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Store::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->onlyOnIndex(),
            TextField::new('address')
                ->setLabel('Адрес'),
            TextField::new('description')
                ->setLabel('Описание'),
            AssociationField::new('city')
                ->setLabel('Город'),
            TextField::new('img_link')
                ->setLabel('Ссылка на изображение'),
            TextField::new('phone')
                ->setLabel('Номер телефона'),
            TextField::new('schedule')
                ->setLabel('Расписание'),
            NumberField::new('longitude')
                ->setLabel('Долгота')
                ->setNumDecimals(6),
            NumberField::new('latitude')
                ->setLabel('Широта')
                ->setNumDecimals(6)

        ];
    }
}
