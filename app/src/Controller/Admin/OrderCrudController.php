<?php

namespace App\Controller\Admin;

use App\Entity\Doctors;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class DoctorCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Doctors::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->onlyOnIndex(),
            TextField::new('name')
                ->setLabel('Имя'),
            TextField::new('area')
                ->setLabel('Область'),
            TextField::new('experience')
                ->setLabel('Опыт'),
            TextField::new('imgLink')
                ->setLabel('Ссылка на изображение'),
            IntegerField::new('rating')
                ->setLabel('Рейтинг'),
            IntegerField::new('reviews')
                ->setLabel('Отзывы'),
        ];
    }
}
