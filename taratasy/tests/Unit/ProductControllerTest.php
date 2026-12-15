<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\ProductController;
use flight\database\SimplePdo;
use flight\Engine;
use flight\util\Collection;
use PHPUnit\Framework\TestCase;

class ProductControllerTest extends TestCase
{
    public function testIndexAppliesFiltersAndWhitelistedSorting(): void
    {
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'render'])
            ->getMock();
        $app->method('request')->willReturn((object) [
            'query' => new Collection([
                'q' => 'stylo',
                'category' => '4',
                'status' => 'low',
                'sort' => 'nom; DROP TABLE Produit',
                'direction' => 'desc',
            ]),
        ]);

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['fetchAll'])
            ->getMock();
        $calls = 0;
        $db->expects($this->exactly(2))
            ->method('fetchAll')
            ->willReturnCallback(static function (string $sql, array $params = []) use (&$calls): array {
                ++$calls;
                if ($calls === 1) {
                    self::assertStringContainsString('p.nom LIKE ?', $sql);
                    self::assertStringContainsString('p.categorie_id = ?', $sql);
                    self::assertStringContainsString('p.quantite_stock <= p.seuil_alerte', $sql);
                    self::assertStringContainsString('ORDER BY p.nom DESC', $sql);
                    self::assertStringNotContainsString('DROP TABLE', $sql);
                    self::assertSame(['%stylo%', '%stylo%', '%stylo%', '4'], $params);
                } else {
                    self::assertStringContainsString('FROM Categorie', $sql);
                }

                return [];
            });

        $app->expects($this->once())
            ->method('render')
            ->with('products/index', $this->callback(static function (array $data): bool {
                return $data['filters'] === ['q' => 'stylo', 'category' => '4', 'status' => 'low']
                    && $data['sort'] === 'nom'
                    && $data['direction'] === 'desc'
                    && str_contains($data['sortLinks']['prix'], 'q=stylo')
                    && str_contains($data['sortLinks']['prix'], 'category=4');
            }));

        (new ProductController($app, $db))->index();
    }
}
