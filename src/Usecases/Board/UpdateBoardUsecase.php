<?php declare(strict_types=1);

// |===========================================|
// | Caso de uso para atualização de um quadro |
// |===========================================|

namespace App\Usecases\Board;

use App\Data\Repositories\BoardRepository;
use App\DTO\UpdateBoardDTO;
use Exception;

class UpdateBoardUsecase
{
    public function __construct(
        private BoardRepository $boardRepository,
    ) {}

    public function execute(int $id, UpdateBoardDTO $updateBoardDTO)
    {
        $name = $updateBoardDTO->name;

        if (!isset($name) || !(strlen(trim($name)) > 0)) {
            throw new Exception("The board's name cannot be empty", 400);
        }

        $board = $this->boardRepository->findOneById($id);

        if (!$board) {
            throw new Exception('Board not found', 404);
        }

        $this->boardRepository->update($id, $updateBoardDTO);
    }
}
