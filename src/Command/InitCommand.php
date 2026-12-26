<?php
namespace App\Command;

use App\Entity\{Categorie, User};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\{InputArgument, InputInterface};
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:init', description: 'Crée les catégories et le modérateur')]
class InitCommand extends Command
{
    public function __construct(private EntityManagerInterface $em, private UserPasswordHasherInterface $h) { parent::__construct(); }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED)->addArgument('motdepasse', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $in, OutputInterface $out): int
    {
        foreach (['Roman', 'Scolaire', 'BD', 'Autre'] as $nom) {
            if (!$this->em->getRepository(Categorie::class)->findOneBy(['libelle' => $nom])) {
                $c = new Categorie();
                $c->libelle = $nom;
                $this->em->persist($c);
            }
        }
        $u = $this->em->getRepository(User::class)->findOneBy(['email' => $in->getArgument('email')]) ?? new User();
        $u->email = $in->getArgument('email');
        $u->nom ??= 'Admin';
        $u->prenom ??= 'Modérateur';
        $u->telephone ??= '-';
        $u->roles = ['ROLE_ADMIN'];
        $u->password = $this->h->hashPassword($u, $in->getArgument('motdepasse'));
        $this->em->persist($u);
        $this->em->flush();
        $out->writeln('Initialisation terminée.');
        return Command::SUCCESS;
    }
}
