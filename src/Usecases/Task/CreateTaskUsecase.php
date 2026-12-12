<?php declare(strict_types=1);

// |===========================================|
// | Caso de uso para criação de uma tarefa    |
// |===========================================|

namespace App\Usecases\Task;

use App\Data\Repositories\CardRepository;
use App\Data\Repositories\TaskRepository;
use App\DTO\CreateTaskDTO;
use Exception;

class CreateTaskUsecase
{
    public function __construct(
        private CardRepository $cardRepository,
        private TaskRepository $taskRepository,
    ) {}

    public function execute(CreateTaskDTO $createTaskDTO)
    {
        if (!isset($createTaskDTO->title) || !(strlen(trim($createTaskDTO->title)) > 0)) {
            throw new Exception("The task's title was not provided", 401);
        }

        $hexBackgroundColor = $createTaskDTO->hex_bgcolor;

        if (!preg_match('/^#[a-f0-9]{6}$/i', $hexBackgroundColor)) {
            throw new Exception('Invalid color format', 401);
        }

        $card = $this->cardRepository->findOne($createTaskDTO->card);

        if (!$card) {
            throw new Exception('Card not found', 404);
        }

        $this->taskRepository->create($createTaskDTO);
    }
}
