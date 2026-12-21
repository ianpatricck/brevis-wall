<?php declare(strict_types=1);

// |==============================================|
// | Caso de uso para resgatar muitos cartões     |
// |==============================================|

namespace App\Usecases\Card;

use App\Data\Repositories\CardRepository;
use Exception;

class FindManyCardUsecase
{
    public function __construct(
        private CardRepository $cardRepository
    ) {}

    public function execute(array $params = []): array
    {
        $boardId = !empty($params) && $params["boardId"] ? (int) $params["boardId"] : null;
        $cards = $this->cardRepository->findMany($boardId);

        if (empty($cards)) {
            throw new Exception("Cards could not be found", 404);
        }

        return $cards;
    }
}
