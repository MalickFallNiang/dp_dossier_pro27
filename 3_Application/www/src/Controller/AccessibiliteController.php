<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** UC03 */
final class AccessibiliteController extends AbstractController
{
    #[Route('/accessibilite', name: 'accessibilite', methods: ['GET', 'POST'])]
    public function reglages(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Réglages d\'accessibilité']);
    }

    #[Route('/accessibilite/aide', name: 'accessibilite_aide', methods: ['GET'])]
    public function aide(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Aide à la navigation']);
    }
}
