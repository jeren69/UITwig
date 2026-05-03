<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use App\Service\CategorieService;
use App\Form\CreateCategorieFormType;
use App\Form\UpdateCategorieFormType;
use App\Entity\Categorie;

final class CategorieController extends AbstractController
{
    #[Route('/categorie/categorie/{id}', name: 'app_categorie_categorie')]
    public function categorie(int $id, CategorieService $categorie): Response
    {
        $categorie = $categorie->GetCategorie($id);
        return $this->render('categorie/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    #[Route('/categorie/categories', name: 'app_categorie_categories')]
    public function categories(CategorieService $categorieService): Response
    {
        $categories = $categorieService->GetCategories();

        return $this->render('categorie/categories.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/categorie/create', name:'app_categorie_create')]
    public function create(Request $request, CategorieService $categorieService, SerializerInterface $serializer): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CreateCategorieFormType::class, $categorie);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
            {
                $categories = $categorieService->Create($categorie);
                
                $json = $serializer->serialize($categories, 'json', ['groups' => ['avoidcircularcategorie']]);
                return $this->redirectToRoute('app_categorie_created', ['json' => $json]);
            }
        return $this->render('/categorie/create.html.twig', ['form' => $form]);    
    }

    #[Route('/categorie/update/{id}', name: 'app_categorie_update')]
    public function update(int $id, Request $request, CategorieService $categorieService, SerializerINterface $serializer): Response
    {
        $categorie = $categorieService->GetCategorie($id);
        $form = $this->createForm(UpdateCategorieFormType::class, $categorie);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
            {
                $categorieUpdated = $categorieService->Update($id, $categorie);
                $json = $serializer->serialize($categorie, 'json', ['groups' => ['avoidcircularcategorie']]);
                return $this->redirectToRoute('app_categorie_updated', ['json' => $json]);
            }
        return $this->render('/categorie/update.html.twig', ['form' => $form]);
    }

    #[Route('/categorie/delete/{id}', name: 'app_categorie_delete')]
    public function delete(int $id, CategorieService $categorieService): Response
    {
        $categories = $categorieService->Delete($id);
        return $this->render('/categorie/delete.html.twig', ['categories' => $categories]);
    }

    #[Route('/categorie/created/{json}', name: 'app_categorie_created')]
    public function created(string $json, SerializerInterface $serializer): Response
    {
        $categories = $serializer->deserialize($json, 'App\Entity\Categorie[]', 'json');
        return $this->render('/categorie/created.html.twig', ['categories' => $categories]);
    }

    #[Route('/categorie/updated/{json}', name: 'app_categorie_updated')]
    public function updated(string $json, SerializerInterface $serializer): Response
    {
        $categorie = $serializer->deserialize($json, 'App\Entity\Categorie', 'json');
        return $this->render('/categorie/updated.html.twig', ['categorie' => $categorie]);
    }
}
