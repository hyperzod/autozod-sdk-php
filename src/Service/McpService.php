<?php

namespace Hyperzod\AutozodSdkPhp\Service;

use Hyperzod\AutozodSdkPhp\Enums\HttpMethodEnum;

/**
 * Autozod's AI tools (read-only), in the shape of MCP's tools/list and tools/call.
 */
class McpService extends AbstractService
{
   /**
    * List the AI tools Autozod offers: { tools: [{ name, title, description, inputSchema, annotations }] }
    *
    * @param array $params e.g. ['team_id' => 12]
    *
    * @throws \Hyperzod\AutozodSdkPhp\Exception\ApiErrorException if the request fails
    *
    */
   public function listTools(array $params = [])
   {
      return $this->request(HttpMethodEnum::GET, '/mcp', $params);
   }

   /**
    * Run one AI tool by name and return its result
    *
    * @param array $params ['name' => 'list-autozod-tasks', 'arguments' => [...], 'team_id' => 12]
    *
    * @throws \Hyperzod\AutozodSdkPhp\Exception\ApiErrorException if the request fails
    *
    */
   public function callTool(array $params)
   {
      // MCP arguments are a JSON object: send {} rather than [] when there are none
      $params['arguments'] = (object) ($params['arguments'] ?? []);

      return $this->request(HttpMethodEnum::POST, '/mcp', $params);
   }
}
