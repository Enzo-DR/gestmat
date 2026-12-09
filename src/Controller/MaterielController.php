<?php

namespace App\Controller;

use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'app_materiel')]
    public function index(
        Request $request,
        MaterielRepository $materielRepository
    ): Response {
        $recherche = $request->query->get('q');

        $materiels = $materielRepository->findAvecCategorie($recherche);

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materiels,
            'recherche' => $recherche,
            'nombreResultats' => count($materiels),
        ]);
    }

    #[Route('/materiels/{id}', name: 'app_materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id, MaterielRepository $materielRepository): Response
    {
    $materiel = $materielRepository->find($id);

    if (!$materiel) {
        throw $this->createNotFoundException('Matériel introuvable.');
    }

    return $this->render('materiel/show.html.twig', [
        'materiel' => $materiel,
    ]);
    }

    #[Route('/materiels/categorie/{id}', name: 'app_materiel_categorie', requirements: ['id' => '\d+'])]
    public function categorie(int $id, MaterielRepository $materielRepository): Response
    {
        $categorie = $materielRepository->getEntityManager()
            ->getRepository(\App\Entity\Categorie::class)
            ->find($id);

        if (!$categorie) {
            throw $this->createNotFoundException('Catégorie introuvable.');
        }

        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
            'materiels' => $categorie->getMateriels(),
        ]);
    }
}
