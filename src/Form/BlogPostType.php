<?php

namespace App\Form;

use App\Entity\BlogPost;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class BlogPostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'სათაური (ინგლისურად)',
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ სათაური',
                    ]),
                ],
            ])
            ->add('titleKa', TextType::class, [
                'label' => 'სათაური (ქართულად)',
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ სათაური',
                    ]),
                ],
            ])
            ->add('excerpt', TextareaType::class, [
                'label' => 'ამონარიდი (ინგლისურად)',
                'required' => false,
                'attr' => ['rows' => 3],
                'help' => 'მოკლე აღწერა, რომელიც გამოჩნდება სიაში',
            ])
            ->add('excerptKa', TextareaType::class, [
                'label' => 'ამონარიდი (ქართულად)',
                'required' => false,
                'attr' => ['rows' => 3],
                'help' => 'მოკლე აღწერა, რომელიც გამოჩნდება სიაში',
            ])
            ->add('content', TextareaType::class, [
                'label' => 'შინაარსი (ინგლისურად)',
                'attr' => ['rows' => 10, 'class' => 'tinymce'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ შინაარსი',
                    ]),
                ],
            ])
            ->add('contentKa', TextareaType::class, [
                'label' => 'შინაარსი (ქართულად)',
                'attr' => ['rows' => 10, 'class' => 'tinymce'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ შინაარსი',
                    ]),
                ],
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'სურათი',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '5M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        'mimeTypesMessage' => 'გთხოვთ ატვირთოთ ვალიდური სურათი (JPEG, PNG ან WEBP)',
                    ])
                ],
                'help' => 'მაქსიმალური ზომა: 5MB',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BlogPost::class,
        ]);
    }
}
