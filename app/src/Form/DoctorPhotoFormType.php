<?php

namespace App\Form;

use App\Entity\DoctorPhoto;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Vich\UploaderBundle\Form\Type\VichFileType;

class DoctorPhotoFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('path', TextType::class, [
                'label' => 'Путь',
                'attr' => [
                    'readonly' => true,
                ]
            ])
            ->add('imageFile', VichFileType::class, [
                'label' => 'Файл',
                'required' => true,
                'allow_delete' => false,
                'download_uri' => false,
                'asset_helper' => false,
            ])
            ->add('isMain', CheckboxType::class, [
                'label' => 'Главная фотография',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DoctorPhoto::class,
        ]);
    }
}
