<?php
// src/Repository/RefreshTokenRepository.php
namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Gesdinet\JWTRefreshTokenBundle\Doctrine\RefreshTokenRepositoryInterface;
use App\Entity\RefreshToken;

class RefreshTokenRepository extends ServiceEntityRepository implements RefreshTokenRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RefreshToken::class);
    }

    /**
     * Devuelve los refresh tokens inválidos (expirados)
     */
    public function findInvalid($datetime = null)
    {
        if (!$datetime) {
            $datetime = new \DateTime();
        }

        return $this->createQueryBuilder('r')
            ->where('r.valid <= :now')
            ->setParameter('now', $datetime)
            ->getQuery()
            ->getResult();
    }
}
