<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewCompleteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('approved', CheckboxType::class, [
                'label' => 'Approve this content',
                'required' => false,
                'label_attr' => ['class' => 'form-check-label'],
                'help' => 'Check to approve this content, or leave unchecked to reject it.',
            ])
            ->add('feedback', TextareaType::class, [
                'label' => 'Feedback to Author',
                'required' => true,
                'attr' => [
                    'rows' => 6,
                    'placeholder' => 'Provide feedback for the author. Be specific about what works well and what needs improvement.'
                ],
            ])
            ->add('internalNotes', TextareaType::class, [
                'label' => 'Internal Notes',
                'required' => false,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Notes visible only to other reviewers and editors (optional)'
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}