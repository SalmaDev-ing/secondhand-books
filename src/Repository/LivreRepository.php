<?php
namespace App\Repository;

use App\Entity\Livre;
use App\Enum\Etat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $r) { parent::__construct($r, Livre::class); }

    public function rechercher(string $q, int $categorie, int $vendeur, ?Etat $etat): array
    {
        $qb = $this->createQueryBuilder('l')->orderBy('l.vendu')->addOrderBy('l.id', 'DESC');
        if ($q !== '') $qb->andWhere('LOWER(l.titre) LIKE :q')->setParameter('q', '%'.mb_strtolower($q).'%');
        if ($categorie) $qb->andWhere('l.categorie = :c')->setParameter('c', $categorie);
        if ($vendeur) $qb->andWhere('l.vendeur = :v')->setParameter('v', $vendeur);
        if ($etat) $qb->andWhere('l.etat = :e')->setParameter('e', $etat);
        return $qb->getQuery()->getResult();
    }
}
