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
            ->addMethods(['render'])
            ->getMock();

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
            ->with('accueil/commandes', ['commandes' => []]);

        $controller = new CommandeController($app, $db, $session);
        $controller->commandeByUser();
    }
}
