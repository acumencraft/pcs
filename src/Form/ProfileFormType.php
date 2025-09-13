<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'სახელი (ინგლისურად)',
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
            ->add('lastName', TextType::class, [
                'label' => 'გვარი (ინგლისურად)',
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
            ->add('firstName_ka', TextType::class, [
                'label' => 'სახელი (ქართულად)',
                'property_path' => 'firstNameKa',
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
            ->add('lastName_ka', TextType::class, [
                'label' => 'გვარი (ქართულად)',
                'property_path' => 'lastNameKa',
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
                'label' => 'ელ.ფოსტა',
                'disabled' => true, // Email can't be changed
            ]);
            
        // Add password field only if requested
        if ($options['include_password']) {
            $builder->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,
                'first_options' => [
                    'label' => 'ახალი პაროლი',
                    'attr' => [
                        'autocomplete' => 'new-password',
                    ],
                    'constraints' => [
                        new Length([
                            'min' => 8,
                            'minMessage' => 'პაროლი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                            'max' => 4096,
                        ]),
                    ],
                ],
                'second_options' => [
                    'label' => 'გაიმეორეთ ახალი პაროლი',
                ],
                'invalid_message' => 'პაროლის ველები არ ემთხვევა ერთმანეთს.',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'include_password' => true,
        ]);
    }
}
