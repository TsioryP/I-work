<?php

namespace App\Form;

use App\Entity\Student;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class StudentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('firstName')
            ->add('image', FileType::class, [
            'label' => 'Profile Image (JPEG or PNG file)',
            'mapped' => false,
            'required' => false,
            'constraints' => [
                new File([
                'maxSize' => '1024k',
                'mimeTypes' => [
                    'image/jpeg',
                    'image/png',
                ],
                'mimeTypesMessage' => 'Please upload a valid JPEG or PNG image',
                ])
            ],
            ])
            ->add('email')
            ->add('mention', ChoiceType::class, [
            'choices'  => [
                'Paramedical' => 'Paramedical',
                'Droit' => 'Droit',
                'Informatique' => 'Informatique',
                'Gestion' => 'Gestion',
                'Marketing' => 'Marketing',
                'Communication' => 'Communication',
                'Transit et Douane' => 'Transit et Douane',
                'Commerce' => 'Commerce',
                'Autre' => 'Autre']
                ])
            ->add('level', ChoiceType::class, [
            'choices'  => [
                'Licence 1' => 'Licence 1',
                'Licence 2' => 'Licence 2',
                'Licence 3' => 'Licence 3',
                'Master 1' => 'Master 1',
                'Master 2' => 'Master 2']
                ])
            ->add('gender', ChoiceType::class, [
            'choices'  => [
                'Masculin' => 'Masculin',
                'Féminin' => 'Féminin']
                ])
            ->add('address')
            ->add('contact')
            ->add('experience')
            ->add('skills', TextType::class, [
            'attr' => ['rows' => 5,
            'placeholder' => 'Skills (separate by commas, e.g. HTML,CSS,JavaScript...)'
        ],
            'required' => false,
            
            ])
            ->add('username', TextType::class, [
            'mapped' => false, // pas dans Student, mais on le gère dans le contrôleur
            ])
            ->add('password', PasswordType::class, [
            'mapped' => false,
            ])
            ->add('confirm_password', PasswordType::class, [
            'mapped' => false,
            'label' => 'Confirmer le mot de passe',
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Student::class,
        ]);
    }
}
