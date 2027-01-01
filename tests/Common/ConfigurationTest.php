<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use XoopsModules\Tag\{
    Common\Configuration};

class ConfigurationTest extends TestCase
{
    protected $config;

    protected function setUp(): void
    {
        require \dirname(__DIR__, 2) . '/preloads/autoloader.php';

        $this->config = new Configuration();
    }

    public function testLoadFiles()
    {
        $configFiles = [
            'testConfig' => __DIR__ . '/testConfig.php',
        ];

        $this->config->loadFiles($configFiles);

        $this->assertSame('value', $this->config->get('testConfig.testKey'));
    }

    public function testGet()
    {
        $configArray = [
            'key'    => 'value',
            'nested' => [
                'key' => 'nestedValue',
            ],
        ];

        $this->config->setConfigData('config', $configArray);

        $this->assertSame('value', $this->config->get('config.key'));
        $this->assertSame('nestedValue', $this->config->get('config.nested.key'));
    }

    public function testGetWithDefault()
    {
        $this->assertSame('defaultValue', $this->config->get('nonExistentKey', 'defaultValue'));
    }

    public function testExists()
    {
        $configArray = [
            'key' => 'value',
        ];

        $this->config->setConfigData('config', $configArray);

        $this->assertTrue($this->config->exists('config.key'));
        $this->assertFalse($this->config->exists('nonExistentKey'));
    }
}

