<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class ConfiguratorTest extends TestCase
{
    protected $configurator;

    protected function setUp(): void
    {
        require \dirname(__DIR__, 2) . '/preloads/autoloader.php';
        $this->configurator = new Configurator();
    }

    public function testLoad()
    {
        $configFile = __DIR__ . '/testConfig.php';

        $this->configurator->load($configFile);

        $this->assertSame('value', $this->configurator->get('testKey'));
    }

    public function testGet()
    {
        $configArray = [
            'key'    => 'value',
            'nested' => [
                'key' => 'nestedValue',
            ],
        ];

        $this->configurator->setConfigData($configArray);

        $this->assertSame('value', $this->configurator->get('key'));
        $this->assertSame('nestedValue', $this->configurator->get('nested.key'));
    }

    public function testGetWithDefault()
    {
        $this->assertSame('defaultValue', $this->configurator->get('nonExistentKey', 'defaultValue'));
    }

    public function testExists()
    {
        $configArray = [
            'key' => 'value',
        ];

        $this->configurator->setConfigData($configArray);

        $this->assertTrue($this->configurator->exists('key'));
        $this->assertFalse($this->configurator->exists('nonExistentKey'));
    }

    public function testMerge()
    {
        $base = [
            'key1' => 'value1',
            'key2' => [
                'subKey1' => 'subValue1',
            ],
        ];

        $replacements = [
            'key2' => [
                'subKey1' => 'newSubValue1',
                'subKey2' => 'newSubValue2',
            ],
            'key3' => 'value3',
        ];

        $expectedResult = [
            'key1' => 'value1',
            'key2' => [
                'subKey1' => 'newSubValue1',
                'subKey2' => 'newSubValue2',
            ],
            'key3' => 'value3',
        ];

        $result = $this->configurator->merge($base, $replacements);

        $this->assertSame($expectedResult, $result);
    }
}

