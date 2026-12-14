<?php

namespace App\Security;

use App\Entity\Compte;
use App\Enum\EtatCompte;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/** Seul un compte actif peut se connecter. */
final class CompteChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
    }

    // Vérifié après le mot de passe : l'état d'un compte n'est révélé qu'à son titulaire.
    public function checkPostAuth(UserInterface $user, ?TokenInterface $token = null): void
    {
        if (!$user instanceof Compte) {
            return;
        }

        $message = match ($user->getEtat()) {
            EtatCompte::EN_ATTENTE => 'Votre compte n’est pas encore activé.',
            EtatCompte::DESACTIVE => 'Votre compte est désactivé. Contactez un administrateur.',
            default => null,
        };

        if (null !== $message) {
            throw new CustomUserMessageAccountStatusException($message);
        }
    }
}
