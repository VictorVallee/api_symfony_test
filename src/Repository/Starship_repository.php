<?php
namespace App\Repository;

use App\Entity\Starship;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class Starship_repository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Starship::class);
    }
    public function findByNamePrefix(string $name)
    {
        return $this->createQueryBuilder('s') #starship = s
            ->where('s.name LIKE :name') # en 2 etape on met un placeholder a la place de name pour pas d'injection sql
            ->setParameter('name', $name . '%') #mtn on met name
            ->getQuery()
            ->getResult();
    }
}
?>
