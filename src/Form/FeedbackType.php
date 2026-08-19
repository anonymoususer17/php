<?php

namespace App\Form;

use App\Dto\Feedback;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class FeedbackType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['attr' => ['placeholder' => 'Ada Lovelace']])
            ->add('topic', ChoiceType::class, ['choices' => ['Say hello' => 'Hello', 'Ask a question' => 'Question', 'Share an idea' => 'Idea']])
            ->add('message', TextareaType::class, ['attr' => ['rows' => 4, 'placeholder' => 'What would you like to build?']])
            ->add('send', SubmitType::class, ['label' => 'Send feedback']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Feedback::class]);
    }
}
