<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'vendeur')]
#[UniqueEntity('email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] public ?int $id = null;
    #[ORM\Column(length: 80), Assert\NotBlank] public ?string $nom = null;
    #[ORM\Column(length: 80), Assert\NotBlank] public ?string $prenom = null;
    #[ORM\Column(length: 180, unique: true), Assert\NotBlank, Assert\Email] public ?string $email = null;
    #[ORM\Column(length: 30), Assert\NotBlank] public ?string $telephone = null;
    #[ORM\Column] public array $roles = [];
    #[ORM\Column] public string $password = '';

    public function getUserIdentifier(): string { return (string) $this->email; }
    public function getRoles(): array { return array_unique([...$this->roles, 'ROLE_USER']); }
    public function getPassword(): string { return $this->password; }
    public function eraseCredentials(): void {}
}
