<?php
namespace App\Entity;

use App\Enum\Etat;
use App\Repository\LivreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LivreRepository::class)]
class Livre
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] public ?int $id = null;
    #[ORM\Column(length: 200), Assert\NotBlank] public ?string $titre = null;
    #[ORM\Column(enumType: Etat::class), Assert\NotNull] public ?Etat $etat = null;
    #[ORM\Column(type: Types::DECIMAL, precision: 8, scale: 2), Assert\NotBlank, Assert\Positive] public ?string $prix = null;
    #[ORM\Column(type: Types::DATE_IMMUTABLE), Assert\NotNull, Assert\LessThanOrEqual('today')] public ?\DateTimeImmutable $dateImpression = null;
    #[ORM\Column] public bool $vendu = false;
    #[ORM\ManyToOne, ORM\JoinColumn(nullable: false)] public ?User $vendeur = null;
    #[ORM\ManyToOne, ORM\JoinColumn(nullable: false), Assert\NotNull] public ?Categorie $categorie = null;

    public function isCollector(): bool
    {
        return $this->dateImpression <= new \DateTimeImmutable('-50 years');
    }
}
