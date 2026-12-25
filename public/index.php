<?php

// |============================================|
// | Entrypoint da aplicação                    |
// |============================================|

use DI\ContainerBuilder;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Factory\AppFactory;
use Slim\Psr7\Response;

use App\Controllers\BoardController;
use App\Controllers\CardController;
use App\Controllers\CommentController;
use App\Controllers\TaskController;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

require __DIR__ . "/../vendor/autoload.php";

$app = AppFactory::create();

$app->addBodyParsingMiddleware();

/*
 * Adiciona middleware de errors e sobrescreve a resposta para
 * alguma rota não encontrada.
 */
$app->addErrorMiddleware(true, true, true)->setErrorHandler(
    HttpNotFoundException::class,
    function (
        ServerRequestInterface $_request,
        Throwable $_exception,
        bool $_displayErrorDetails,
    ) {
        $response = new Response();
        $response->getBody()->write(
            json_encode(
                [
                    "code" => 404,
                    "message" => "Resource not found",
                ],
                JSON_PRETTY_PRINT,
            ),
        );

        return $response
            ->withStatus(404)
            ->withHeader("Content-Type", "application/json");
    },
);

/*
 * Habilitando o CORS para receber requests.
 *
 */
$app->add(function (ServerRequestInterface $request, RequestHandlerInterface $handler) use ($app): ResponseInterface {
    if ($request->getMethod() === 'OPTIONS') {
        $response = $app->getResponseFactory()->createResponse();
    } else {
        $response = $handler->handle($request);
    }

    $response = $response
        ->withHeader("Access-Control-Allow-Credentials", "true")
        ->withHeader("Access-Control-Allow-Origin", "*")
        ->withHeader("Access-Control-Allow-Headers", "*")
        ->withHeader("Access-Control-Allow-Methods", "GET, POST, PUT, PATCH, DELETE, OPTIONS")
        ->withHeader("Cache-Control", "no-store, no-cache, must-revalidate, max-age=0")
        ->withHeader("Pragma", "no-cache");

    if (ob_get_contents()) {
        ob_clean();
    }

    return $response;
});

/*
 * Container que injeta as dependências dos controladores.
 */
$appContainerBuilder = new ContainerBuilder();
$appContainerBuilder->addDefinitions(__DIR__ . "/di-config.php");
$appContainer = $appContainerBuilder->build();

/*
 * Rota que define o entrypoint da aplicação
 */
$app->get("/", function ($_request, $response) {
    $html = file_get_contents(__DIR__ . "/dist/index.html");
    $response->getBody()->write($html);
    return $response->withHeader("Content-Type", "text/html");
});

/*
 * Rota que define o Swagger para documentar a API
 */
$app->get("/api", function ($_request, $response) {
    $html = file_get_contents(__DIR__ . "/swagger.html");
    $response->getBody()->write($html);
    return $response->withHeader("Content-Type", "text/html");
});

/*
 * Rota para enxergar o arquivo gerado do Swagger com api:generate
 */
$app->get("/swagger-json", function ($_request, $response) {
    $swaggerJson = file_get_contents(__DIR__ . "/swagger.json");
    $response->getBody()->write($swaggerJson);
    return $response->withStatus(200);
});

/*
 * Grupo de rotas da API.
 */
$app->group("/api", function ($api) use ($appContainer) {

    // Controllers
    $boardController   = $appContainer->get(BoardController::class);
    $cardController    = $appContainer->get(CardController::class);
    $taskController    = $appContainer->get(TaskController::class);
    $commentController = $appContainer->get(CommentController::class);

    // Boards
    $api->get("/boards", [$boardController, "findMany"]);
    $api->get("/boards/details", [$boardController, "findAll"]);
    $api->post("/boards/create", [$boardController, "create"]);
    $api->put("/boards/{id}", [$boardController, "update"]);
    $api->delete("/boards/{id}", [$boardController, "delete"]);

    // Cards
    $api->get("/cards", [$cardController, "findMany"]);
    $api->get("/cards/{id}", [$cardController, "findOne"]);
    $api->post("/cards/create", [$cardController, "create"]);
    $api->put("/cards/{id}", [$cardController, "update"]);
    $api->delete("/cards/{id}", [$cardController, "delete"]);

    // Tasks
    $api->get("/tasks/{id}", [$taskController, "findOne"]);
    $api->get("/tasks", [$taskController, "findMany"]);
    $api->post("/tasks/create", [$taskController, "create"]);
    $api->put("/tasks/{id}", [$taskController, "update"]);
    $api->delete("/tasks/{id}", [$taskController, "delete"]);
    $api->patch("/tasks/move/{id}", [$taskController, "move"]);

    // Comments
    $api->get("/comments/{id}", [$commentController, "findOne"]);
    $api->get("/comments", [$commentController, "findMany"]);
    $api->post("/comments/create", [$commentController, "create"]);
    $api->patch("/comments/{id}", [$commentController, "update"]);
    $api->delete("/comments/{id}", [$commentController, "delete"]);
});

/* Iniciando o servidor */
$app->run();
