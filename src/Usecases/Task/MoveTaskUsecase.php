<?php declare(strict_types=1);

// |=============================================|
// | Caso de uso para mover uma task para        |
// | outro card                                  |
// |=============================================|

namespace App\Usecases\Task;

use App\Data\Repositories\CardRepository;
use App\Data\Repositories\TaskRepository;
use Exception;

class MoveTaskUsecase
{
    public function __construct(
        private TaskRepository $taskRepository,
        private CardRepository $cardRepository
    ) {}

    public function execute(int $taskId, int $newCardId): void
    {
        $task = $this->taskRepository->findOne($taskId);

        if (!$task) {
            throw new Exception("Task could not be found!", 404);
        }

        $card = $this->cardRepository->findOne($newCardId);

        if (!$card) {
            throw new Exception("Card could not be found!", 404);
        }

        $cardSource = $this->cardRepository->findOne($task->getCard());

        if ($card->getBoard() != $cardSource->getBoard()) {
            throw new Exception("Card does not belongs to the same board!", 400);
        }

        $this->taskRepository->move(taskId: $taskId, cardId: $newCardId);
    }
}
