<?php

namespace App\Form;

use App\Entity\Company;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class CompanyType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('image', FileType::class, [
                'label' => 'Company Logo',
                'required' => false,
                'mapped' => true,
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'maxSizeMessage' => 'The image should not exceed 2MB.',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image (JPEG, PNG, GIF).',
                    ]),
                ],
            ])
            ->add('address')
            ->add('status')
            ->add('sector')
            ->add('email', EmailType::class, [
                'label' => 'Email Address',
                'mapped' => false,
                'required' => true,
            ])
            ->add('username', TextType::class, [
                'mapped' => false, // pas dans Company, mais on le gère dans le contrôleur
                'label' => 'Username'
            ])
            ->add('password', PasswordType::class, [
                'mapped' => false, // car c'est pour User, pas Company
                'label' => 'Mot de passe'
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Company::class,
        ]);
    }
}
