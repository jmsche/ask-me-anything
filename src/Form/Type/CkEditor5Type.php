<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\StimulusBundle\Helper\StimulusHelper;

/**
 * @extends AbstractType<string>
 */
final class CkEditor5Type extends AbstractType
{
    public function __construct(
        #[Autowire(service: 'stimulus.helper')]
        private readonly StimulusHelper $stimulusHelper,
    ) {}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setRequired(['config_name'])
            ->setAllowedTypes('config_name', 'string')
            ->setDefault('upload_url', null)
            ->setAllowedTypes('upload_url', ['null', 'string'])
            // CKEditor hides the textarea, so the browser cannot show the "required" validation message
            ->setDefault('required', false)
        ;
    }

    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        $values = ['configName' => $options['config_name']];
        if (null !== $options['upload_url']) {
            $values['uploadUrl'] = $options['upload_url'];
        }

        $attr = $this->stimulusHelper->createStimulusAttributes();
        $attr->addController('ckeditor5', $values);

        $view->vars['attr'] = array_merge($view->vars['attr'], $attr->toArray());
    }

    public function getParent(): string
    {
        return TextareaType::class;
    }
}
