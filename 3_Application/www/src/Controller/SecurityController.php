<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** UC05 */
final class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'connexion', methods: ['GET', 'POST'])]
    public function connexion(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Se connecter']);
    }

    #[Route('/mot-de-passe-oublie', name: 'mot_de_passe_oublie', methods: ['GET', 'POST'])]
    public function motDePasseOublie(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Mot de passe oublié']);
    }
}
