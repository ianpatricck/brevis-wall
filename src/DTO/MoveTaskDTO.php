<?php declare(strict_types=1);

// |============================================|
// | DTO para mover uma tarefa                  |
// |============================================|

namespace App\DTO;

use OpenApi\Attributes as OA;

#[OA\Schema(
    title: 'MoveTaskDTO',
    description: 'Move a task'
)]
class MoveTaskDTO
{
    public function __construct(
        #[OA\Property(
            title: 'newCardId',
            format: 'int64',
            example: 3,
        )]
        public int $newCardId,
    ) {}
}
