<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConfigFeaturesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add(
            'auto_update',
            ChoiceType::class,
            [
                'label'      => 'mautic.plugin.logokit.auto_update',
                'label_attr' => ['class' => 'control-label'],
                'required'   => false,
                'choices'    => [
                    'mautic.core.form.no'  => false,
                    'mautic.core.form.yes' => true,
                ],
                'attr' => [
                    'class' => 'form-control',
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
