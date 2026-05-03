<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use App\Entity\Produit;
use App\Service\ProduitService;
use App\Form\CreateProduitFormType;
use App\Form\UpdateProduitFormType;

final class ProduitController extends AbstractController
{
    #[Route('/produit/produit/{id}', name: 'app_produit_produit')]
    public function produit(int $id, ProduitService $produitService): Response
    {
        $produit = $produitService->GetProduit($id);
    
        return $this->render('produit/produit.html.twig', [
            'produit' => $produit,
        ]);
    }

    #[Route('/produit/produits', name:'app_produit_produits')]
    public function produits(ProduitService $produitService): Response
    {
        $produits = $produitService->GetProduits();

        return $this->render('produit/produits.html.twig', [
            'produits' => $produits
        ]);
    } 

    #[Route('/produit/create',name: 'app_produit_create')]
    public function create(Request $request, ProduitService $produitService, SerializerInterface $serializer): Response
    {
        $produit = new Produit();
        $form = $this->createForm(CreateProduitFormType::class, $produit);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
            {
                $produits = $produitService->Create($produit);
                // dd($produits[0]->getCategorie()->getNom());
                // dd($produits);
                $json = $serializer->serialize($produits, 'json', ['groups'=>['avoidcircularproduit']]);
                // dd($json);
                return $this->redirectToRoute('app_produit_created', ['json' => $json]);
            }
        return $this->render('/produit/create.html.twig', ['form' => $form]);
    } 

    #[Route('/produit/update/{id}', name:'app_produit_update')]
    public function update(int $id, Request $request, ProduitService $produitService, SerializerInterface $serializer): Response
    {
        $produit = $produitService->GetProduit($id);
        $form = $this->createForm(UpdateProduitFormType::class, $produit);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
            {
                $produitUpdated = $produitService->Update($id, $produit);
                $json = $serializer->serialize($produitUpdated, 'json', ['groups' => ['avoidcircularproduit']]);
                return $this->redirectToRoute('app_produit_updated', ['json' => $json]);
            }
            return $this->render('/produit/update.html.twig', ['form' => $form]);
    }

    #[Route('/produit/delete/{id}', name: 'app_produit_delete')]
    public function delete(int $id, ProduitService $produitService): Response
    {
        $produits = $produitService->Delete($id);
        return $this->render('/produit/delete.html.twig', ['produits' => $produits]);
    }

    #[Route('/produit/created/{json}', name: 'app_produit_created')]
    public function created(string $json, SerializerInterface $serializer): Response
    {
        
        $produits = $serializer->deserialize($json, 'App\Entity\Produit[]', 'json');
        // dd($produits[0]->getCategorie());
        return $this->render('/produit/created.html.twig', ['produits' => $produits]);
    }

        #[Route('/produit/updated/{json}', name: 'app_produit_updated')]
    public function updated(string $json, SerializerInterface $serializer): Response
    {
        $produit = $serializer->deserialize($json, 'App\Entity\Produit', 'json');
        return $this->render('/produit/updated.html.twig', ['produit' => $produit]);
    }
}
