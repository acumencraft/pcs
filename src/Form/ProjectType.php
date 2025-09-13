<?php

namespace App\Form;

use App\Entity\Project;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class ProjectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'სათაური',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის სათაური'
                ]
            ])
            ->add('titleKa', TextType::class, [
                'label' => 'სათაური (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის სათაური ქართულად'
                ]
            ])
            ->add('summary', TextareaType::class, [
                'label' => 'მოკლე აღწერა',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის მოკლე აღწერა',
                    'rows' => 3
                ]
            ])
            ->add('summaryKa', TextareaType::class, [
                'label' => 'მოკლე აღწერა (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის მოკლე აღწერა ქართულად',
                    'rows' => 3
                ]
            ])
            ->add('content', TextareaType::class, [
                'label' => 'შინაარსი',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის სრული შინაარსი',
                    'rows' => 10,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('contentKa', TextareaType::class, [
                'label' => 'შინაარსი (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის სრული შინაარსი ქართულად',
                    'rows' => 10,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('goals', TextareaType::class, [
                'label' => 'მიზნები',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის მიზნები',
                    'rows' => 6,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('goalsKa', TextareaType::class, [
                'label' => 'მიზნები (ქართულად)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის მიზნები ქართულად',
                    'rows' => 6,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('startDate', DateType::class, [
                'label' => 'დაწყების თარიღი',
                'widget' => 'single_text',
                'required' => false
            ])
            ->add('endDate', DateType::class, [
                'label' => 'დასრულების თარიღი',
                'widget' => 'single_text',
                'required' => false
            ])
            ->add('budget', TextType::class, [
                'label' => 'ბიუჯეტი',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროექტის ბიუჯეტი'
                ]
            ])
            ->add('funder', TextType::class, [
                'label' => 'დამფინანსებელი',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ დამფინანსებელი ორგანიზაცია'
                ]
            ])
            ->add('funderKa', TextType::class, [
                'label' => 'დამფინანსებელი (ქართულად)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ დამფინანსებელი ორგანიზაცია ქართულად'
                ]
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
                        ],
                        'mimeTypesMessage' => 'გთხოვთ ატვირთოთ სურათი (JPEG, PNG, GIF)',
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
            'data_class' => Project::class,
        ]);
    }
}
