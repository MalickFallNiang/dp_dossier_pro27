<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC13 */
#[IsGranted('ROLE_ADMIN')]
final class ValidationController extends AbstractController
{
    #[Route('/admin/validations', name: 'admin_validations', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Enregistrements à valider']);
    }

    #[Route('/admin/validations/{id}', name: 'admin_validation_ecouter', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function ecouter(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Écouter l\'enregistrement']);
    }

    #[Route('/admin/validations/{id}/valider', name: 'admin_validation_valider', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function valider(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Valider']);
    }

    #[Route('/admin/validations/{id}/refuser', name: 'admin_validation_refuser', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function refuser(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Refuser']);
    }
}
