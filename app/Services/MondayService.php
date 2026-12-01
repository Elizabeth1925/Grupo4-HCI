<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MondayService
{
    protected string $token;
    protected string $boardId;
    protected string $apiUrl = 'https://api.monday.com/v2';

    public function __construct()
    {
        $this->token = (string) env('MONDAY_API_TOKEN');
        $this->boardId = (string) env('MONDAY_BOARD_ID');
    }

    public function isConfigured(): bool
    {
        return !empty($this->token) && !empty($this->boardId);
    }

    protected function query(string $query, array $variables = []): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->token,
            'Content-Type' => 'application/json',
            'API-Version' => '2023-10',
        ])->post($this->apiUrl, [
            'query' => $query,
            'variables' => $variables,
        ]);

        $data = $response->json() ?? [];

        if ($response->failed() || isset($data['errors'])) {
            $errorMessage = $data['errors'][0]['message'] ?? $response->body();
            Log::error('Monday API Error: ' . $errorMessage);
            throw new \Exception('Error de Monday.com: ' . $errorMessage);
        }

        return $data;
    }

    public function createGroup(string $groupName): string
    {
        $query = 'mutation ($boardId: ID!, $groupName: String!) {
            create_group (board_id: $boardId, group_name: $groupName) {
                id
            }
        }';

        $result = $this->query($query, [
            'boardId' => $this->boardId,
            'groupName' => $groupName,
        ]);

        if (!isset($result['data']['create_group']['id'])) {
            throw new \Exception('No se pudo obtener el ID del grupo creado en Monday.com.');
        }

        return $result['data']['create_group']['id'];
    }

    public function createItem(string $groupId, array $itemData): void
    {
        $query = 'mutation ($boardId: ID!, $groupId: String!, $itemName: String!, $columnValues: JSON!) {
            create_item (board_id: $boardId, group_id: $groupId, item_name: $itemName, column_values: $columnValues) {
                id
            }
        }';

        $priorityLabel = match ($itemData['priority'] ?? 'Medium') {
            'Critical' => 'Crítica',
            'High' => 'Alta',
            'Medium' => 'Media',
            'Low' => 'Baja',
            default => 'Media',
        };

        $columnValues = json_encode([
            'status' => ['label' => 'Listo para empezar'],
            'priority' => ['label' => $priorityLabel],
            'numbers' => $itemData['story_points'] ?? 0,
            'texto' => $itemData['epic'] ?? 'General',
            'link' => [
                'url' => 'https://github.com/Elizabeth1925/Grupo4-HCI',
                'text' => 'Repositorio Grupo 4 HCI',
            ],
        ]);

        $this->query($query, [
            'boardId' => $this->boardId,
            'groupId' => $groupId,
            'itemName' => $itemData['title'] ?? 'Ítem de Backlog',
            'columnValues' => $columnValues,
        ]);
    }

    public function syncBacklog(string $sprintName, array $items): int
    {
        $groupId = $this->createGroup($sprintName);
        $count = 0;

        foreach ($items as $item) {
            $this->createItem($groupId, $item);
            $count++;
        }

        return $count;
    }
}
