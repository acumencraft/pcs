<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'form.first_name',
                'translation_domain' => 'security',
                'required' => true,
                'attr' => [
                    'placeholder' => 'form.first_name'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'სახელი აუცილებელია',
                    ]),
                    new Length([
                        'min' => 2,
                        'minMessage' => 'სახელი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                        'max' => 50,
                        'maxMessage' => 'სახელი უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს',
                    ]),
                ],
            ])
            ->add('firstName_ka', TextType::class, [
                'label' => 'form.first_name_ka',
                'translation_domain' => 'security',
                'required' => true,
                'attr' => [
                    'placeholder' => 'form.first_name_ka'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'სახელი ქართულად აუცილებელია',
                    ]),
                    new Length([
                        'min' => 2,
                        'minMessage' => 'სახელი ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                        'max' => 50,
                        'maxMessage' => 'სახელი ქართულად უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს',
                    ]),
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'form.last_name',
                'translation_domain' => 'security',
                'required' => true,
                'attr' => [
                    'placeholder' => 'form.last_name'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გვარი აუცილებელია',
                    ]),
                    new Length([
                        'min' => 2,
                        'minMessage' => 'გვარი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                        'max' => 50,
                        'maxMessage' => 'გვარი უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს',
                    ]),
                ],
            ])
            ->add('lastName_ka', TextType::class, [
                'label' => 'form.last_name_ka',
                'translation_domain' => 'security',
                'required' => true,
                'attr' => [
                    'placeholder' => 'form.last_name_ka'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გვარი ქართულად აუცილებელია',
                    ]),
                    new Length([
                        'min' => 2,
                        'minMessage' => 'გვარი ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                        'max' => 50,
                        'maxMessage' => 'გვარი ქართულად უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს',
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'form.email',
                'translation_domain' => 'security',
                'attr' => [
                    'autocomplete' => 'email',
                    'placeholder' => 'form.email'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'ელ. ფოსტა აუცილებელია',
                    ]),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'form.agree_terms',
                'translation_domain' => 'security',
                'mapped' => false,
                'constraints' => [
                    new IsTrue([
                        'message' => 'წესებს და პირობებს უნდა დაეთანხმოთ',
                    ]),
                ],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'first_options' => [
                    'label' => 'form.password',
                    'translation_domain' => 'security',
                    'attr' => [
                        'placeholder' => 'form.password'
                    ],
                ],
                'second_options' => [
                    'label' => 'form.repeat_password',
                    'translation_domain' => 'security',
                    'attr' => [
                        'placeholder' => 'form.repeat_password'
                    ],
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'პაროლი აუცილებელია',
                    ]),
                    new Length([
                        'min' => 8,
                        'minMessage' => 'თქვენი პაროლი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                        'max' => 4096,
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
