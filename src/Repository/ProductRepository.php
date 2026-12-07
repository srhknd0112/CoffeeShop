<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Récupère les produits selon les filtres sélectionnés.
     */
    public function findWithFilters(
        ?string $marque,
        ?string $categorie,
        ?float $prixMax
    ): array {

        $query = $this->createQueryBuilder('p')
            ->leftJoin('p.brand', 'b')
            ->leftJoin('p.category', 'c')
            ->addSelect('b', 'c');

        // Filtre par marque
        if (!empty($marque)) {
            $query
                ->andWhere('b.name = :marque')
                ->setParameter('marque', $marque);
        }

        // Filtre par catégorie
        if (!empty($categorie)) {
            $query
                ->andWhere('c.name = :categorie')
                ->setParameter('categorie', $categorie);
        }

        // Filtre par prix maximum
        if ($prixMax !== null) {
            $query
                ->andWhere('p.price <= :prixMax')
                ->setParameter('prixMax', $prixMax);
        }

        return $query
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
