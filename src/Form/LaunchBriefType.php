<?php

namespace App\Form;

use App\Dto\LaunchBrief;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class LaunchBriefType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('projectName', TextType::class, ['label' => 'Project name', 'attr' => ['placeholder' => 'Atlas']])
            ->add('launchType', ChoiceType::class, ['label' => 'Launch target', 'choices' => ['MVP' => 'MVP', 'Public launch' => 'Public launch', 'Internal tool' => 'Internal tool']])
            ->add('goal', TextareaType::class, ['label' => 'What outcome are you chasing?', 'attr' => ['rows' => 3, 'placeholder' => 'Help remote teams make confident decisions faster.']])
            ->add('create', SubmitType::class, ['label' => 'Generate launch plan']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
    'data_class' => LaunchBrief::class,
    'csrf_token_id' => 'launch_brief',
]);
    }
}
