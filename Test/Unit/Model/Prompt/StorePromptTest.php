<?php
/**
 * @package   Angeo_McpServer
 * @copyright Copyright (c) Angeo
 * @license   MIT
 */
declare(strict_types=1);

namespace Angeo\McpServer\Test\Unit\Model\Prompt;

use Angeo\McpServer\Model\Config;
use Angeo\McpServer\Model\Prompt\StorePrompt;
use Angeo\McpServer\Model\Tool\ToolRegistry;
use PHPUnit\Framework\TestCase;

/**
 * di.xml builds prompt arguments as a keyed array (<item name="query">).
 * MCP `prompts/list` needs `arguments` as a JSON array, so the keys must go.
 */
class StorePromptTest extends TestCase
{
    public function testKeyedDiArgumentsAreReturnedAsList(): void
    {
        $prompt = new StorePrompt(
            $this->createMock(Config::class),
            $this->createMock(ToolRegistry::class),
            'find_product',
            'Find something in %s',
            'Search the live %s catalog',
            'Search %s for {query}.',
            [
                'query' => [
                    'name'        => 'query',
                    'description' => 'What you are looking for',
                    'required'    => true,
                ],
            ]
        );

        $arguments = $prompt->getArguments();

        self::assertTrue(array_is_list($arguments));
        self::assertSame(
            '[{"name":"query","description":"What you are looking for","required":true}]',
            json_encode($arguments)
        );
    }
}
