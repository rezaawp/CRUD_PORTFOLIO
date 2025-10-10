<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Laravel\Lumen\Exceptions\Handler as ExceptionHandler;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        ValidationException::class,
        MethodNotAllowedHttpException::class,
        UnprocessableEntityHttpException::class,
        BadRequestException::class,
    ];

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $exception)
    {
        if (app()->bound('sentry') && $this->shouldReport($exception)) {
            app('sentry')->captureException($exception);
        }

        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof NotFoundHttpException) {
            return api_response(
                Response::HTTP_NOT_FOUND,
                $exception->getMessage() ? $exception->getMessage() : 'Not Found',
                null,
                'API endpoint not found'
            );
        }

        if ($exception instanceof ModelNotFoundException) {
            return api_response(
                Response::HTTP_NOT_FOUND,
                'Not Found',
                null,
                'Resource not found | ' . $exception->getMessage()
            );
        }

        if ($exception instanceof ValidationException) {
            return api_response(
                Response::HTTP_UNPROCESSABLE_ENTITY,
                'Validation Error',
                null,
                [
                    'old' => $request->all(),
                    // 'fields' => $exception->response->original
                    'fields' => $exception->errors()
                ]
            );
        }

        if ($exception instanceof UnprocessableEntityHttpException) {
            return api_response(
                Response::HTTP_UNPROCESSABLE_ENTITY,
                'Unprocessable Entity',
                null,
                $exception->getMessage() . ' | ' . $exception->getFile()
            );
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            return api_response(
                Response::HTTP_METHOD_NOT_ALLOWED,
                'Method Not Allowed',
                null,
                'Unsupported http method'
            );
        }

        if ($exception instanceof BadRequestException) {
            return api_response(
                Response::HTTP_BAD_REQUEST,
                'Bad Request',
                null,
                $exception->getMessage()
            );
        }

        if ($exception instanceof HttpException) {
            if ($exception->getStatusCode() === Response::HTTP_FORBIDDEN) {
                return api_response(
                    $exception->getStatusCode(),
                    $exception->getMessage() !== '' ? $exception->getMessage() : 'Forbidden Error',
                );
            }
        }

        if ($exception instanceof PermissionDoesNotExist) {
            return api_response(Response::HTTP_NOT_FOUND, "permission not found");
        }

        if ($exception instanceof \Spatie\Permission\Exceptions\UnauthorizedException) {
            return api_response(Response::HTTP_FORBIDDEN, $exception->getMessage() ? $exception->getMessage() : 'Forbidden');
        }

        if (config('app.env') === 'local') {
            return parent::render($request, $exception);
        }

        return api_response(
            Response::HTTP_INTERNAL_SERVER_ERROR,
            $exception->getMessage() ? $exception->getMessage() : 'Internal Server Error',
            null,
            'An error has occurred'
        );
    }
}
