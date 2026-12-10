<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Entity\Pret;
use App\Form\PretType;
use App\Repository\PretRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class PretController extends AbstractController
{
    
    #[Route('/materiels/{id}/preter', name: 'app_pret_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function preter(
        Materiel $materiel,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$materiel->estDisponible()) {
            $this->addFlash('danger', 'Ce matériel est déjà emprunté.');

            return $this->redirectToRoute('app_materiel_show', [
                'id' => $materiel->getId(),
            ]);
        }

        $pret = new Pret();

        $form = $this->createForm(PretType::class, $pret);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $pret->setMateriel($materiel);
            $pret->setDateDebut(new \DateTimeImmutable());

            $entityManager->persist($pret);
            $entityManager->flush();

            $this->addFlash('success', 'Le prêt a été enregistré.');

            return $this->redirectToRoute('app_materiel_show', [
                'id' => $materiel->getId(),
            ]);
        }

        return $this->render('pret/new.html.twig', [
            'form' => $form,
            'materiel' => $materiel,
        ]);
    }

    
    #[Route('/prets/{id}/retour', name: 'app_pret_retour', methods: ['POST'])]
    #[IsGranted('ROLE_GESTIONNAIRE')]
    public function retour(
        Pret $pret,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'retour' . $pret->getId(),
            $request->request->get('_token')
        )) {
            if ($pret->getDateRetour() === null) {
                $pret->setDateRetour(new \DateTimeImmutable());
                $entityManager->flush();

                $this->addFlash('success', 'Le retour du matériel a été enregistré.');
            }
        }

        return $this->redirectToRoute('app_materiel_show', [
            'id' => $pret->getMateriel()->getId(),
        ]);
    }

   
    #[Route('/mes-prets', name: 'app_mes_prets', methods: ['GET'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function mesPrets(PretRepository $pretRepository): Response
    {
        $prets = $pretRepository->findBy(
            ['emprunteur' => $this->getUser()],
            ['dateDebut' => 'DESC']
        );

        return $this->render('pret/mes_prets.html.twig', [
            'prets' => $prets,
        ]);
    }
}
