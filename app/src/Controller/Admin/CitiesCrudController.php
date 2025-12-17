<?php

namespace App\Controller\Admin;

use App\Entity\Store;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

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
            IntegerField::new('city_id')
                ->setLabel('ID города'),
            TextField::new('img_link')
                ->setLabel('Ссылка на изображение'),
            TextField::new('phone')
                ->setLabel('Номер телефона'),
            TextField::new('schedule')
                ->setLabel('Расписание')
        ];
    }
}
