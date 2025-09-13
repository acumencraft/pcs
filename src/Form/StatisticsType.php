<?php

namespace App\Form;

use App\Entity\Statistics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class StatisticsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'სათაური',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ სათაური'
                ]
            ])
            ->add('titleKa', TextType::class, [
                'label' => 'სათაური (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ სათაური ქართულად'
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'აღწერა',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ აღწერა',
                    'rows' => 5
                ]
            ])
            ->add('descriptionKa', TextareaType::class, [
                'label' => 'აღწერა (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ აღწერა ქართულად',
                    'rows' => 5
                ]
            ])
            ->add('value', TextType::class, [
                'label' => 'მნიშვნელობა',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ სტატისტიკის მნიშვნელობა'
                ]
            ])
            ->add('unit', TextType::class, [
                'label' => 'ერთეული',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ ერთეული (მაგ.: "%", "ლარი", "კაცი")'
                ],
                'required' => false
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'სურათი',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                            'image/svg+xml',
                        ],
                        'mimeTypesMessage' => 'გთხოვთ ატვირთოთ სურათი (JPEG, PNG, GIF, SVG)',
                    ])
                ],
                'attr' => [
                    'class' => 'form-control-file'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Statistics::class,
        ]);
    }
}
