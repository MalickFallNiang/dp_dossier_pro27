<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC08 */
#[IsGranted('ROLE_USER')]
final class HistoriqueController extends AbstractController
{
    #[Route('/historique', name: 'historique', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Historique']);
    }

    #[Route('/historique/{id}/reprendre', name: 'historique_reprendre', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function reprendre(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Reprendre la lecture']);
    }

    #[Route('/historique/effacer', name: 'historique_effacer', methods: ['POST'])]
    public function effacer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Effacer l\'historique']);
    }
}
