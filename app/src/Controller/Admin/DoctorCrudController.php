<?php

namespace App\Controller\Admin;

use App\Entity\Doctors;
use App\Services\FileUploader;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class DoctorCrudController extends AbstractCrudController
{
    public function __construct(
    )
    {
    }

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
            ImageField::new('photo')
                ->setLabel('Фото')
                ->setBasePath('/uploads/doctors')
                ->setUploadDir('public/uploads/doctors')
                ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
                ->setRequired(false),
            IntegerField::new('rating')
                ->setLabel('Рейтинг'),
            IntegerField::new('reviews')
                ->setLabel('Отзывы'),
        ];

    }
}
