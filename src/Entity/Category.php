<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Traits\PrimaryKeyTrait;
use App\Entity\Traits\WeightTrait;
use App\Validator\IconAlias;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Leapt\CoreBundle\Validator\Constraints\Slug;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[UniqueEntity('slug')]
#[UniqueEntity('icon')]
class Category
{
    use PrimaryKeyTrait;
    use WeightTrait;

    #[ORM\Column(type: Types::STRING, length: 40)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 40)]
    private ?string $name = null;

    #[ORM\Column(type: Types::STRING, length: 40, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 40)]
    #[Slug]
    private ?string $slug = null;

    #[ORM\Column(type: Types::STRING, length: 20, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 20)]
    #[IconAlias]
    private ?string $icon = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): void
    {
        $this->slug = $slug;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function setIcon(?string $icon): void
    {
        $this->icon = $icon;
    }
}
