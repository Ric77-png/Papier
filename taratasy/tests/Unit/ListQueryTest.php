<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\ListQuery;
use PHPUnit\Framework\TestCase;

class ListQueryTest extends TestCase
{
    public function testSortOnlyUsesWhitelistedColumnsAndDirections(): void
    {
        [$key, $direction, $sql] = ListQuery::sort(
            ['sort' => 'nom; DROP TABLE Produit', 'direction' => 'desc'],
            ['nom' => 'p.nom', 'prix' => 'p.prix'],
            'nom'
        );

        self::assertSame('nom', $key);
        self::assertSame('desc', $direction);
        self::assertSame('p.nom DESC', $sql);
    }

    public function testSortUsesRequestedColumnAndConfiguredDefaultDirection(): void
    {
        [$key, $direction, $sql] = ListQuery::sort(
            [],
            ['date' => 'c.date_commande', 'id' => 'c.id'],
            'date',
            'desc'
        );

        self::assertSame(['date', 'desc', 'c.date_commande DESC'], [$key, $direction, $sql]);
    }

    public function testDateRejectsInvalidCalendarDates(): void
    {
        self::assertSame('2026-12-15', ListQuery::date('2026-12-15'));
        self::assertSame('', ListQuery::date('2026-02-30'));
        self::assertSame('', ListQuery::date('15-12-2026'));
    }

    public function testUrlsKeepActiveFiltersAndDropEmptyValues(): void
    {
        self::assertSame(
            '/clients?q=Marie&date_from=2026-12-01&page=2',
            ListQuery::url('/clients', ['q' => 'Marie', 'date_from' => '2026-12-01', 'date_to' => '', 'page' => 2])
        );
    }
}
