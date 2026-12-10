<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConfigAuthType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            'apitoken',
            PasswordType::class,
            [
                'label'      => 'mautic.plugin.logokit.apitoken',
                'label_attr' => ['class' => 'control-label'],
                'required'   => true,
                'attr'       => [
                    'class'       => 'form-control',
                    'placeholder' => 'Secret API token',
                ],
            ]
        );

        $builder->add(
            'publishabletoken',
            TextType::class,
            [
                'label'      => 'mautic.plugin.logokit.publishabletoken',
                'label_attr' => ['class' => 'control-label'],
                'required'   => false,
                'attr'       => [
                    'class'       => 'form-control',
                    'placeholder' => 'Publishable token (optional)',
                ],
            ]
        );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'integration' => null,
        ]);
    }
}
