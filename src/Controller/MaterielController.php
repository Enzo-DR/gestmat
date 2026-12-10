<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Form\MaterielType;
use Doctrine\ORM\EntityManagerInterface;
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

    #[Route('/materiels/ajouter', name: 'app_materiel_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
         $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        $this->addFlash('success', 'Le materiel à été ajouté avec succès');
        return $this->redirectToRoute('app_materiel');
        }
        return $this->render('materiel/nex.html.twig', [
        'form' => $form,
        ]);
    }  


    #[Route('/materiels/{id}/modifier', name: 'app_materiel_edit')]
    public function edit(Materiel $materiel,Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        $this->addFlash('success', 'Le materiel à été modifier avec succès');
        return $this->redirectToRoute('app_materiel');
        }
        return $this->render('materiel/edit.html.twig', [
        'form' => $form,
        'materiel' => $materiel,
        ]);
    } 

    #[Route('/materiels/{id}/supprimer', name: 'app_materiel_delete', methods: ['POST'])]
    
    public function delete(Request $request,EntityManagerInterface $em): Response
    {
        $jeton = $request->getPayload()->getString('_token');

        if ($this->isCsrfTokenValid('delete' . $materiel->getId(), $jeton)) {
        $em->remove($materiel);
        $em->flush();
        $this->addFlash('success', 'Le materiel a été supprimé.');

        } else {
        $this->addFlash('danger', 'Jeton invalide : le materiel n\'a pas été supprimé.');
        }

        return $this->redirectToRoute('app_materiel');
    }
}
