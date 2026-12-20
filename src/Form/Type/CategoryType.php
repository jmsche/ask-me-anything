<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\Entity\Category;
use Leapt\SlugTypeBundle\Form\SlugType;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CategoryType extends AbstractType
{
    /**
     * @param list<string> $iconAliases
     */
    public function __construct(
        #[Autowire(param: 'app.icon_aliases')]
        private readonly array $iconAliases,
    ) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'category.field.name',
            ])
            ->add('slug', SlugType::class, [
                'label'  => 'category.field.slug',
                'target' => 'name',
            ])
            ->add('icon', ChoiceType::class, [
                'label' => 'category.field.icon',
                'choices' => array_combine($this->iconAliases, $this->iconAliases),
                'choice_translation_domain' => false,
                'autocomplete' => true,
            ])
            ->add('weight', IntegerType::class, [
                'label' => 'category.field.weight',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Category::class,
        ]);
    }
}
