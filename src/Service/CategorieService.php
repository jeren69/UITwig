<?php

namespace App\Service;

use Doctrine\Persistence\ManagerRegistry;
use App\Repository\CategorieRepository;
use App\Entity\Categorie;

class CategorieService
{
    private ManagerRegistry $managerRegistry;
    private CategorieRepositorie $categorieRepositorie;

    public function __construct(ManagerRegistry $_managerRegistry, CategorieRepository $_categorieRepository)
    {
        $this->managerRegistry = $_managerRegistry;
        $this->categorieRepository = $_categorieRepository;
    }

    public function GetCategorie(int $id): Categorie
    {
        $categorie = $this->categorieRepository->find($id);
        // dd($categorie->getProduits()[0]->getNom());
        return $categorie;
    }

    public function GetCategories(): array
    {
        $categories = $this->categorieRepository->findAll();
        return $categories; 
    }

    public function Create(Categorie $categorie): array
    {
        $manager =$this->managerRegistry->getManager();
        // $manager->persist($categorie);
        // $manager->flush();

        $categories = $this->GetCategories();
    
        return $categories;
    }

    public function Update(int $id, Categorie $categorie): Categorie
    {
        $categorieStocked = $this->GetCategorie($id);
        $categorieStocked->setNom($categorie->getNom());
        

        $manager = $this->managerRegistry->getManager();
        $manager->flush();

        $categorieUpdated = $this->GetCategorie($id);
        return $categorieUpdated;
    }

    public function Delete(int $id): array
    {
        $categorie = $this->GetCategorie($id);
        $manager = $this->managerRegistry->getManager();
        // $manager->remove($categorie);
        // $manager->flush();

        $categories = $this->GetCategories();
        return $categories;
    }
}