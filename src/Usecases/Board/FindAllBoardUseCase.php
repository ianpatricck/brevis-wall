<?php

declare(strict_types=1);

// |==========================================|
// | Caso de uso para resgatar todos os       |
// | quadros e com seus respectivos           |
// | filhos (Cards e Tasks)                   |
// |==========================================|

namespace App\Usecases\Board;

use App\Data\Repositories\BoardRepository;
use App\Data\Repositories\CardRepository;
use App\Data\Repositories\TaskRepository;
use Exception;

class FindAllBoardUseCase
{
    public function __construct(
        private BoardRepository $boardRepository,
        private CardRepository $cardRepository,
        private TaskRepository $taskRepository,
    ) {}

    public function execute(): array
    {
        $boardsList = [];
        $boards = $this->boardRepository->findAll();

        if (empty($boards)) {
            throw new Exception("Boards could not be found", 404);
        }

        foreach ($boards as $board) {
            if ($board && isset($board->id)) {
                $boardsList[$board->id] = [
                    "id" => $board->id,
                    "name" => $board->name,
                    "description" => $board->description,
                    "cards" => [],
                ];
            }
        }

        $cards = $this->cardRepository->findAll();
        $cardsList = [];

        foreach ($cards as $card) {
            if ($card) {
                $cardBody = [
                    "board_id" => $card->board_id,
                ];

                $cardsList[$card->id] = $cardBody;
                $boardsList[$card->board_id]["cards"][$card->id] = [
                    "name" => $card->name,
                    "tasks" => [],
                ];
            }
        }

        $tasks = $this->taskRepository->findAll();

        foreach ($tasks as $task) {
            if ($task) {
                $cardsList[$task->card_id]["tasks"][] = [
                    "id" => $task->id,
                    "name" => $task->title,
                    "description" => $task->body
                ];

                if (isset($cardsList[$task->card_id]["board_id"])) {
                    $boardId    = $cardsList[$task->card_id]["board_id"];
                    $taskCardId = $task->card_id;

                    $boardsList[$boardId]["cards"][$taskCardId]["tasks"][] = [
                        "id" => $task->id,
                        "name" => $task->title,
                        "description" => $task->body
                    ];
                }
            }
        }

        $boards = array_values($boardsList);
        return $boards;
    }
}
