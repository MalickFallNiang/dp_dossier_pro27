<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** UC01, UC02 */
final class CatalogueController extends AbstractController
{
    #[Route('/catalogue', name: 'catalogue', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Catalogue']);
    }

    #[Route('/livres/{id}', name: 'livre_fiche', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function fiche(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Fiche du livre']);
    }
}
