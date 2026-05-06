<?php

namespace App\Listener;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CustomExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof HttpExceptionInterface) {
            $statusCode = $exception->getStatusCode();
            $headers = $exception->getHeaders();
            $message = $exception->getMessage();
        } else {
            $statusCode = 500;
            $headers = [];
            $message = "Internal Server Error";
        }

        $response = new JsonResponse([
            'success' => false,
            'error' => $message,
        ], $statusCode, $headers);

        $event->setResponse($response);
    }
}
