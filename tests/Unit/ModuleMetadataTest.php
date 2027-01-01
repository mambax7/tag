<?php

declare(strict_types=1);

namespace XoopsModules\Tag\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ModuleMetadataTest extends TestCase
{
    public function testModuleLayout(): void
    {
        $root = dirname(__DIR__, 2);
        /** @var array{module:string,phpVersion:int} $profile */
        $profile = json_decode((string) file_get_contents($root . '/.xoops-devops.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertFileExists($root . '/xoops_version.php');
        self::assertMatchesRegularExpression('/^[a-zA-Z0-9_-]+$/D', $profile['module']);
        self::assertGreaterThanOrEqual($profile['phpVersion'], PHP_VERSION_ID);
        self::assertFileExists($root . '/language/english/modinfo.php');
    }
}
