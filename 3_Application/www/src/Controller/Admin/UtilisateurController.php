<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC14 */
#[IsGranted('ROLE_ADMIN')]
final class UtilisateurController extends AbstractController
{
    #[Route('/admin/utilisateurs', name: 'admin_utilisateurs', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Gestion des utilisateurs']);
    }

    #[Route('/admin/utilisateurs/creer', name: 'admin_utilisateur_creer', methods: ['GET', 'POST'])]
    public function creer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Créer un utilisateur']);
    }

    #[Route('/admin/utilisateurs/{id}/modifier', name: 'admin_utilisateur_modifier', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function modifier(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Modifier un utilisateur']);
    }

    #[Route('/admin/utilisateurs/{id}/reinitialiser', name: 'admin_utilisateur_reinitialiser', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function reinitialiser(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Réinitialiser le mot de passe']);
    }

    #[Route('/admin/utilisateurs/{id}/desactiver', name: 'admin_utilisateur_desactiver', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function desactiver(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Désactiver le compte']);
    }
}
