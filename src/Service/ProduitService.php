<?php

namespace App\Service;

use Doctrine\Persistence\ManagerRegistry;
use App\Repository\ProduitRepository;
use App\Entity\Produit;


class ProduitService
{

    private ManagerRegistry $managerRegistry;
    private ProduitRepository $produitRepository;

    public function __construct(ManagerRegistry $_managerRegistry, ProduitRepository $_produitRepository)
    {
        $this->managerRegistry = $_managerRegistry;
        $this->produitRepository = $_produitRepository;
    }
    public function GetProduit(int $id): Produit
    {
        $produit = $this->produitRepository->find($id);
        return $produit;
    }

    public function GetProduits(): array
    {
        $produits = $this->produitRepository->findAll();

        return $produits;
    }

    public function Create(Produit $produit): array
    {
        $manager = $this->managerRegistry->getManager();
        // $manager->persist($produit);
        // $manager->flush();

        $produits = $this->GetProduits();
        
        return $produits;
    }

    public function Update(int $id, Produit $produit): Produit
    {
        $produitStocked = $this->GetProduit($id);
        $produitStocked->setNom($produit->getNom());
        $produitStocked->setPrix($produit->getPrix());
        $produitStocked->setCategorie($produit->getCategorie());

        $manager = $this->managerRegistry->getManager();
        $manager->flush();

        $produitUpdated = $this->GetProduit($id);
        return $produitUpdated;
    }

    public function Delete(int $id): array
    {
        $produit = $this->GetProduit($id);
        $manager = $this->managerRegistry->getManager();
        // $manager->remove($produit);
        // $manager->flush();

        $produits = $this->GetProduits();
        return $produits;
    }
}