<?php

use App\Exceptions\BaseException;
use App\Http\Responses\Api\BaseResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\UnauthorizedException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (ValidationException $e){
            return null;
        });
        $exceptions->render(function (BaseException $e){
            return BaseResponse::exceptionData($e);
        });
        $exceptions->render(function (ModelNotFoundException $e){
            return BaseResponse::errorData(ResponseAlias::HTTP_NOT_FOUND, $e->getMessage());
        });
        $exceptions->render(function (UnauthorizedException $e){
            return BaseResponse::errorData(ResponseAlias::HTTP_FORBIDDEN,"You don't have access to this action");
        });
        $exceptions->render(function (AccessDeniedHttpException $e){
            return BaseResponse::errorData(ResponseAlias::HTTP_FORBIDDEN,"You don't have access to this action");
        });
        $exceptions->render(function (AuthenticationException $e){
            return BaseResponse::errorData(ResponseAlias::HTTP_UNAUTHORIZED,"Unauthorized");
        });
        $exceptions->render(function (NotFoundHttpException $e){
            return BaseResponse::errorData(ResponseAlias::HTTP_NOT_FOUND,"Route not found");
        });
        $exceptions->render(function (AuthorizationException $e){
            return BaseResponse::errorData(ResponseAlias::HTTP_FORBIDDEN,"You don't have access to this action");
        });
    })->create();
