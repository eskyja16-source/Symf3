<?php

namespace App\Form;

use App\Entity\VideoGame;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VideoGameType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Название игры',
            ])

            ->add('releaseYear', IntegerType::class, [
                'label' => 'Год выпуска',
            ])

            ->add('description', TextareaType::class, [
                'label' => 'Описание игры',
                'attr' => [
                    'rows' => 4,
                ],
            ])

            ->add('price', NumberType::class, [
                'label' => 'Цена',
                'scale' => 2,
            ])

            ->add('ageLimit', IntegerType::class, [
                'label' => 'Возрастной рейтинг',
            ])

            ->add('genre', TextType::class, [
                'label' => 'Жанр',
                'mapped' => false,
            ])

            ->add('developer', TextType::class, [
                'label' => 'Разработчик',
                'mapped' => false,
            ])

            ->add('image', FileType::class, [
                'label' => 'Выбрать обложку',
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'accept' => 'image/jpeg,image/png,image/webp,image/gif',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VideoGame::class,
        ]);
    }
}
