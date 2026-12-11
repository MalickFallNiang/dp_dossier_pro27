<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC15 */
#[IsGranted('ROLE_ADMIN')]
final class StatistiqueController extends AbstractController
{
    #[Route('/admin/statistiques', name: 'admin_statistiques', methods: ['GET'])]
    public function tableauDeBord(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Statistiques']);
    }

    #[Route('/admin/statistiques/export', name: 'admin_statistiques_export', methods: ['GET'])]
    public function exporter(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Export des statistiques']);
    }
}
