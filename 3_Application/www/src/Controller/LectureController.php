<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC06 */
#[IsGranted('ROLE_USER')]
final class LectureController extends AbstractController
{
    #[Route('/lecture/{id}', name: 'lecture_formats', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function formats(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Choisir un format']);
    }

    #[Route('/lecture/{id}/{format}', name: 'lecture_lecteur', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function lecteur(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Lecteur']);
    }

    #[Route('/lecture/{id}/position', name: 'lecture_position', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function position(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Position de lecture']);
    }
}
