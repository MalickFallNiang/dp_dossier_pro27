<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** UC04 */
final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'inscription', methods: ['GET', 'POST'])]
    public function inscription(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Créer un compte']);
    }

    #[Route('/inscription/confirmation/{jeton}', name: 'inscription_confirmation', methods: ['GET'])]
    public function confirmation(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Confirmation du compte']);
    }
}
