<?php

namespace App\Form;

use App\Entity\Program;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class ProgramType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'სათაური',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის სათაური'
                ]
            ])
            ->add('titleKa', TextType::class, [
                'label' => 'სათაური (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის სათაური ქართულად'
                ]
            ])
            ->add('summary', TextareaType::class, [
                'label' => 'მოკლე აღწერა',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის მოკლე აღწერა',
                    'rows' => 3
                ]
            ])
            ->add('summaryKa', TextareaType::class, [
                'label' => 'მოკლე აღწერა (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის მოკლე აღწერა ქართულად',
                    'rows' => 3
                ]
            ])
            ->add('content', TextareaType::class, [
                'label' => 'შინაარსი',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის სრული შინაარსი',
                    'rows' => 10,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('contentKa', TextareaType::class, [
                'label' => 'შინაარსი (ქართულად)',
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის სრული შინაარსი ქართულად',
                    'rows' => 10,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('objectives', TextareaType::class, [
                'label' => 'მიზნები',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის მიზნები',
                    'rows' => 6,
                    'class' => 'markdown-editor'
                ]
            ])
            ->add('objectivesKa', TextareaType::class, [
                'label' => 'მიზნები (ქართულად)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის მიზნები ქართულად',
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
            ->add('location', TextType::class, [
                'label' => 'ლოკაცია',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის ლოკაცია'
                ]
            ])
            ->add('locationKa', TextType::class, [
                'label' => 'ლოკაცია (ქართულად)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის ლოკაცია ქართულად'
                ]
            ])
            ->add('organizer', TextType::class, [
                'label' => 'ორგანიზატორი',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის ორგანიზატორი'
                ]
            ])
            ->add('organizerKa', TextType::class, [
                'label' => 'ორგანიზატორი (ქართულად)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'შეიყვანეთ პროგრამის ორგანიზატორი ქართულად'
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
            'data_class' => Program::class,
        ]);
    }
}
