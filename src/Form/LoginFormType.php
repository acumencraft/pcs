<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Email;

class LoginFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Dump options for debugging
        dump([
            'form_options' => $options,
            'csrf_protection' => $options['csrf_protection'] ?? null,
            'csrf_field_name' => $options['csrf_field_name'] ?? null,
            'csrf_token_id' => $options['csrf_token_id'] ?? null,
        ]);
        
        $builder
            ->add('email', EmailType::class, [
                'label' => 'form.email',
                'translation_domain' => 'security',
                'attr' => [
                    'autocomplete' => 'email',
                    'placeholder' => 'form.email'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ, შეიყვანოთ თქვენი ელ.ფოსტა',
                    ]),
                    new Email([
                        'message' => 'გთხოვთ, შეიყვანოთ სწორი ელ.ფოსტის მისამართი',
                    ]),
                ],
            ])
            ->add('password', PasswordType::class, [
                'label' => 'form.password',
                'translation_domain' => 'security',
                'attr' => [
                    'autocomplete' => 'current-password',
                    'placeholder' => 'form.password'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'გთხოვთ, შეიყვანოთ თქვენი პაროლი',
                    ]),
                ],
            ])
            ->add('remember_me', CheckboxType::class, [
                'label' => 'form.remember_me',
                'translation_domain' => 'security',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
            'csrf_field_name' => '_csrf_token',
            'csrf_token_id'   => 'authenticate',
        ]);
    }
}
