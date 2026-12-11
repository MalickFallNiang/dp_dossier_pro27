<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC11 */
#[IsGranted('ROLE_ADMIN')]
final class LivreController extends AbstractController
{
    #[Route('/admin/livres', name: 'admin_livres', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Gestion des livres']);
    }

    #[Route('/admin/livres/ajouter', name: 'admin_livre_ajouter', methods: ['GET', 'POST'])]
    public function ajouter(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Ajouter un livre']);
    }

    #[Route('/admin/livres/{id}/modifier', name: 'admin_livre_modifier', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function modifier(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Modifier un livre']);
    }

    #[Route('/admin/livres/{id}/publier', name: 'admin_livre_publier', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function publier(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Publier un livre']);
    }

    #[Route('/admin/livres/{id}/retirer', name: 'admin_livre_retirer', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function retirer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Retirer un livre']);
    }
}
