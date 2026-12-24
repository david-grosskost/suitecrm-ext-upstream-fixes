<?php

declare(strict_types=1);

namespace SuiteCrmExt\UpstreamFixes\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SuiteCrmExt\UpstreamFixes\ApiParticipant;

final class ApiParticipantTest extends TestCase
{
    /**
     * @return iterable<string, array{bool, bool, mixed, mixed, mixed}>
     */
    public static function records(): iterable
    {
        yield 'créée par l\'API pour soi : ajoutée' => [true, true, '/legacy/Api/V8/module', 'u-1', 'u-1'];
        yield 'modifiée par l\'API : inchangée' => [false, false, '/legacy/Api/V8/module', 'u-1', 'u-1'];
        yield 'créée par le formulaire : laissée à SuiteCRM' => [false, true, '/legacy/index.php', 'u-1', 'u-1'];
        yield 'adresse de l\'API en paramètre seulement : refusée' => [false, true, '/legacy/index.php?x=/Api/V8/', 'u-1', 'u-1'];
        yield 'attribuée à quelqu\'un d\'autre : personne n\'est ajouté' => [false, true, '/legacy/Api/V8/module', 'u-2', 'u-1'];
        yield 'sans responsable' => [false, true, '/legacy/Api/V8/module', null, 'u-1'];
        yield 'personne n\'est connecté' => [false, true, '/legacy/Api/V8/module', '', ''];
        yield 'hors requête web (tâche planifiée)' => [false, true, null, 'u-1', 'u-1'];
    }

    #[DataProvider('records')]
    public function testApplies(bool $expected, bool $isNew, mixed $address, mixed $assigned, mixed $current): void
    {
        self::assertSame($expected, ApiParticipant::applies($isNew, $address, $assigned, $current));
    }
}
