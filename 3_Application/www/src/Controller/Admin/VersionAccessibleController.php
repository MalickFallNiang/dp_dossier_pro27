<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC12 */
#[IsGranted('ROLE_ADMIN')]
final class VersionAccessibleController extends AbstractController
{
    #[Route('/admin/livres/{id}/versions/importer', name: 'admin_version_importer', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function importer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Importer une version']);
    }

    #[Route('/admin/livres/{id}/versions/generer', name: 'admin_version_generer', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function generer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Générer l\'audio']);
    }

    #[Route('/admin/versions/{id}/modifier', name: 'admin_version_modifier', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function modifier(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Modifier une version']);
    }

    #[Route('/admin/versions/{id}/archiver', name: 'admin_version_archiver', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function archiver(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Archiver une version']);
    }
}
