<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\ORM\EntityRepository;

class ReviewAssignType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reviewers', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'fullName',
                'multiple' => true,
                'expanded' => false,
                'required' => true,
                'label' => 'Select Reviewers',
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('u')
                        ->where('u.roles LIKE :role')
                        ->setParameter('role', '%"ROLE_REVIEWER"%')
                        ->orderBy('u.lastName', 'ASC');
                },
            ])
            ->add('dueDate', DateTimeType::class, [
                'label' => 'Review Due Date',
                'required' => false,
                'widget' => 'single_text',
                'html5' => true,
            ])
            ->add('instructions', TextareaType::class, [
                'label' => 'Instructions for Reviewers',
                'required' => false,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Provide any specific instructions for the reviewers'
                ],
            ])
            ->add('notifyReviewers', CheckboxType::class, [
                'label' => 'Send email notification to reviewers',
                'required' => false,
                'data' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
        ]);
    }
}