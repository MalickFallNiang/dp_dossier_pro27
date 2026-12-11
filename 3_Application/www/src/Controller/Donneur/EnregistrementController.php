<?php

namespace App\Controller\Donneur;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC09, UC10 */
#[IsGranted('ROLE_DONNEUR')]
final class EnregistrementController extends AbstractController
{
    #[Route('/donneur/enregistrements', name: 'donneur_enregistrements', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Mes enregistrements']);
    }

    #[Route('/donneur/enregistrements/nouveau', name: 'donneur_enregistrement_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Nouvel enregistrement']);
    }

    #[Route('/donneur/enregistrements/{id}', name: 'donneur_enregistrement_detail', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function detail(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Détail de l\'enregistrement']);
    }

    #[Route('/donneur/enregistrements/{id}/modifier', name: 'donneur_enregistrement_modifier', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function modifier(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Modifier l\'enregistrement']);
    }

    #[Route('/donneur/enregistrements/{id}/soumettre', name: 'donneur_enregistrement_soumettre', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function soumettre(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Soumettre à validation']);
    }

    #[Route('/donneur/enregistrements/{id}/supprimer', name: 'donneur_enregistrement_supprimer', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function supprimer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Supprimer l\'enregistrement']);
    }
}
