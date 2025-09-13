<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotCompromisedPassword;
use Symfony\Component\Validator\Constraints\PasswordStrength;

class ChangePasswordFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'options' => [
                    'attr' => [
                        'autocomplete' => 'new-password',
                    ],
                ],
                'first_options' => [
                    'constraints' => [
                        new NotBlank([
                            'message' => 'პაროლი აუცილებელია',
                        ]),
                        new Length([
                            'min' => 12,
                            'minMessage' => 'თქვენი პაროლი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს',
                            // max length allowed by Symfony for security reasons
                            'max' => 4096,
                        ]),
                        new PasswordStrength([
                            'message' => 'პაროლი ძალიან სუსტია. გთხოვთ, გამოიყენოთ უფრო რთული პაროლი',
                        ]),
                        new NotCompromisedPassword([
                            'message' => 'ეს პაროლი გამოირკვა მონაცემთა გაჟონვის შედეგად. გთხოვთ აირჩიოთ სხვა პაროლი',
                        ]),
                    ],
                    'label' => 'ახალი პაროლი',
                ],
                'second_options' => [
                    'label' => 'გაიმეორეთ პაროლი',
                ],
                'invalid_message' => 'პაროლის ველები არ ემთხვევა ერთმანეთს.',
                // Instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
