<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC07 */
#[IsGranted('ROLE_USER')]
final class FavoriController extends AbstractController
{
    #[Route('/favoris', name: 'favoris', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Mes favoris']);
    }

    #[Route('/favoris/{id}/ajouter', name: 'favori_ajouter', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function ajouter(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Ajouter aux favoris']);
    }

    #[Route('/favoris/{id}/retirer', name: 'favori_retirer', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function retirer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Retirer des favoris']);
    }
}
