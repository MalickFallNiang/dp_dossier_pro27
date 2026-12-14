<?php

namespace App\Tests\Controller;

use App\DataFixtures\AppFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** UC05. Suppose les fixtures chargées dans la base de test. */
final class ConnexionTest extends WebTestCase
{
    private function seConnecter(KernelBrowser $client, string $email, string $motDePasse = AppFixtures::MOT_DE_PASSE): void
    {
        $client->request('GET', '/connexion');
        $client->submitForm('Se connecter', ['_username' => $email, '_password' => $motDePasse]);
    }

    public function testConnexionPuisDeconnexion(): void
    {
        $client = static::createClient();
        $this->seConnecter($client, 'lecteur@example.org');

        self::assertResponseRedirects('/catalogue');
        $client->followRedirect();

        $client->submitForm('Se déconnecter');
        self::assertResponseRedirects('/catalogue');

        $client->request('GET', '/favoris');
        self::assertResponseRedirects('http://localhost/connexion');
    }

    #[DataProvider('refus')]
    public function testConnexionRefusee(string $email, string $motDePasse, string $message): void
    {
        $client = static::createClient();
        $this->seConnecter($client, $email, $motDePasse);
        $client->followRedirect();

        self::assertSelectorTextContains('[role="alert"]', $message);

        $client->request('GET', '/favoris');
        self::assertResponseRedirects('http://localhost/connexion');
    }

    public static function refus(): iterable
    {
        yield 'mauvais mot de passe' => ['lecteur@example.org', 'faux', 'incorrect'];
        yield 'adresse inconnue' => ['inconnu@example.org', 'faux', 'incorrect'];
        yield 'compte en attente' => ['attente@example.org', AppFixtures::MOT_DE_PASSE, 'pas encore activé'];
        yield 'compte désactivé' => ['desactive@example.org', AppFixtures::MOT_DE_PASSE, 'désactivé'];
        yield 'état non révélé sans le bon mot de passe' => ['desactive@example.org', 'faux', 'incorrect'];
    }

    #[DataProvider('droits')]
    public function testDroitsParRole(string $email, string $url, int $statut): void
    {
        $client = static::createClient();
        $this->seConnecter($client, $email);
        $client->request('GET', $url);

        self::assertResponseStatusCodeSame($statut);
    }

    public static function droits(): iterable
    {
        yield ['lecteur@example.org', '/favoris', 200];
        yield ['lecteur@example.org', '/donneur/enregistrements', 403];
        yield ['lecteur@example.org', '/admin/livres', 403];
        yield ['donneur@example.org', '/favoris', 200];
        yield ['donneur@example.org', '/donneur/enregistrements', 200];
        yield ['donneur@example.org', '/admin/livres', 403];
        yield ['admin@example.org', '/favoris', 200];
        yield ['admin@example.org', '/admin/livres', 200];
        yield ['admin@example.org', '/super-admin/roles', 403];
        yield ['superadmin@example.org', '/admin/livres', 200];
        yield ['superadmin@example.org', '/super-admin/roles', 200];
    }
}
