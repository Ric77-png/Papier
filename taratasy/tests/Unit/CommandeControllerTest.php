<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\CommandeController;
use flight\database\SimplePdo;
use flight\Engine;
use flight\Session;
use PHPUnit\Framework\TestCase;

class CommandeControllerTest extends TestCase
{
    public function testCommandeByUserUsesSessionUserId(): void
    {
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['render', 'request'])
            ->getMock();
        $app->method('request')->willReturn((object) [
            'query' => new \flight\util\Collection(),
        ]);

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['fetchAll'])
            ->getMock();

        $db->expects($this->once())
            ->method('fetchAll')
            ->with(
                $this->callback(static fn (string $sql): bool => str_contains($sql, 'WHERE c.utilisateur_id = ?')),
                [42]
            )
            ->willReturn([]);

        $session = new Session([
            'start_session' => false,
            'test_mode' => true,
            'test_session_id' => 'commande-test',
        ]);
        $session->set('user_id', 42);

        $app->expects($this->once())
            ->method('render')
            ->with('accueil/commandes', $this->callback(static function (array $data): bool {
                return $data['commandes'] === []
                    && $data['filters'] === ['q' => '', 'status' => '', 'date_from' => '', 'date_to' => '']
                    && $data['sort'] === 'date'
                    && $data['direction'] === 'desc'
                    && $data['resetUrl'] === '/accueil/mes-commandes'
                    && isset($data['sortLinks']['date']);
            }));

        $controller = new CommandeController($app, $db, $session);
        $controller->commandeByUser();
    }

    public function testShowForUserRendersCommandeDetailsInsideAccueil(): void
    {
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['render'])
            ->getMock();

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['fetchRow', 'fetchAll'])
            ->getMock();

        $commande = new \flight\util\Collection([
            'id' => 7,
            'utilisateur_id' => 42,
            'date_commande' => '2026-12-15 10:00:00',
            'statut' => 'en_attente',
            'montant_total' => 1500,
        ]);
        $lignes = [[
            'id' => 3,
            'produit_id' => 9,
            'nom_produit' => 'Produit test',
            'reference_produit' => 'REF-9',
            'quantite' => 1,
            'prix_unitaire' => 1500,
            'sous_total' => 1500,
        ]];

        $db->expects($this->once())
            ->method('fetchRow')
            ->with(
                $this->stringContains('utilisateur_id = ?'),
                ['7', 42]
            )
            ->willReturn($commande);

        $db->expects($this->once())
            ->method('fetchAll')
            ->with(
                $this->stringContains('WHERE lc.commande_id = ?'),
                ['7']
            )
            ->willReturn($lignes);

        $session = new Session([
            'start_session' => false,
            'test_mode' => true,
            'test_session_id' => 'commande-detail-test',
        ]);
        $session->set('user_id', 42);

        $app->expects($this->once())
            ->method('render')
            ->with('accueil/show', [
                'commande' => $commande,
                'lignes' => $lignes,
            ]);

        $controller = new CommandeController($app, $db, $session);
        $controller->showForUser('7');
    }

    public function testGestionnaireCanCancelPendingCommande(): void
    {
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'redirect'])
            ->getMock();
        $app->method('request')->willReturn((object) [
            'data' => ['csrf_token' => 'valid-token'],
        ]);
        $app->expects($this->once())
            ->method('redirect')
            ->with('/commandes/7');

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['runQuery'])
            ->getMock();
        $db->expects($this->once())
            ->method('runQuery')
            ->with(
                $this->stringContains("statut = 'en_attente'"),
                ['annulee', '7']
            );

        $session = new Session([
            'start_session' => false,
            'test_mode' => true,
            'test_session_id' => 'commande-annulation-test',
        ]);
        $session->set('user_role', 'gestionnaire');
        $session->set('csrf_token', 'valid-token');

        $controller = new CommandeController($app, $db, $session);
        $controller->cancelByManager('7');
    }

    public function testClientCannotCancelCommandeFromManagementAction(): void
    {
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['redirect'])
            ->getMock();
        $app->expects($this->once())
            ->method('redirect')
            ->with('/');

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['runQuery'])
            ->getMock();
        $db->expects($this->never())->method('runQuery');

        $session = new Session([
            'start_session' => false,
            'test_mode' => true,
            'test_session_id' => 'commande-annulation-client-test',
        ]);
        $session->set('user_role', 'utilisateur');

        $controller = new CommandeController($app, $db, $session);
        $controller->cancelByManager('7');
    }
}
