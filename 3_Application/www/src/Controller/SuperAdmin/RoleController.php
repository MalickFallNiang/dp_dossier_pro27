<?php

namespace App\Controller\SuperAdmin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** UC16 */
#[IsGranted('ROLE_SUPER_ADMIN')]
final class RoleController extends AbstractController
{
    #[Route('/super-admin/roles', name: 'super_admin_roles', methods: ['GET'])]
    public function liste(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Rôles et permissions']);
    }

    #[Route('/super-admin/roles/{id}/attribuer', name: 'super_admin_role_attribuer', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function attribuer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Attribuer un rôle']);
    }

    #[Route('/super-admin/roles/{id}/retirer', name: 'super_admin_role_retirer', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function retirer(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Retirer un rôle']);
    }

    #[Route('/super-admin/permissions', name: 'super_admin_permissions', methods: ['GET', 'POST'])]
    public function permissions(): Response
    {
        return $this->render('a_construire.html.twig', ['titre' => 'Matrice des droits']);
    }
}
