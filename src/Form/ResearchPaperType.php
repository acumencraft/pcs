<?php

namespace App\Form;

use App\Entity\ResearchPaper;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class ResearchPaperType extends AbstractType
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
            ->add('title_ka', TextType::class, [
                'label' => 'სათაური (ქართულად)',
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ სათაური',
                    ]),
                ],
            ])
            ->add('abstract', TextareaType::class, [
                'label' => 'აბსტრაქტი (ინგლისურად)',
                'attr' => ['rows' => 6, 'class' => 'tinymce'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ აბსტრაქტი',
                    ]),
                ],
            ])
            ->add('abstract_ka', TextareaType::class, [
                'label' => 'აბსტრაქტი (ქართულად)',
                'attr' => ['rows' => 6, 'class' => 'tinymce'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ შეიყვანოთ აბსტრაქტი',
                    ]),
                ],
            ])
            ->add('authors', TextType::class, [
                'label' => 'ავტორები (ინგლისურად)',
                'required' => false,
                'help' => 'მძიმით გამოყოფილი სია',
            ])
            ->add('authors_ka', TextType::class, [
                'label' => 'ავტორები (ქართულად)',
                'required' => false,
                'help' => 'მძიმით გამოყოფილი სია',
            ])
            ->add('publicationDate', DateType::class, [
                'label' => 'პუბლიკაციის თარიღი',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('pdfFile', FileType::class, [
                'label' => 'PDF ფაილი',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '10M',
                        'mimeTypes' => [
                            'application/pdf',
                        ],
                        'mimeTypesMessage' => 'გთხოვთ ატვირთოთ მხოლოდ PDF ფაილი',
                    ])
                ],
                'help' => 'მაქსიმალური ზომა: 10MB',
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'გარეკანის სურათი',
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
            'data_class' => ResearchPaper::class,
        ]);
    }
}
