<?php

// |============================================|
// | Exporta os controladores com DI            |
// |============================================|

use App\Controllers\BoardController;
use App\Controllers\CardController;
use App\Controllers\TaskController;

use function DI\create;

return [
    'boardController' => create(BoardController::class),
    'cardController'  => create(CardController::class),
    'taskController'  => create(TaskController::class),
];
