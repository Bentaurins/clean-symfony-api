<?php

namespace App\EventSubscriber;

use App\DTO\LoginRequest;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class LoginValidationSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly ValidatorInterface $validator
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['validateLogin', 16]
        ];
    }

    public function validateLogin(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (
            !$request->isMethod('POST')
            || $request->getPathInfo() !== '/api/login'
        ) {
            return;
        }

        $data = json_decode(
            $request->getContent(),
            true
        );

        $login = new LoginRequest(
            is_array($data) ? $data : []
        );

        $violations = $this->validator->validateProperty(
            $login,
            'email'
        );

        if (count($violations) === 0) {
            $violations = $this->validator->validateProperty(
                $login,
                'password'
            );
        }

        if (count($violations) > 0) {
            $event->setResponse(
                new JsonResponse([
                    'error' => $violations[0]->getMessage()
                ], 400)
            );

            return;
        }

        $request->attributes->set('login_data', [
            'email' => $login->email,
            'password' => $login->password
        ]);
    }
}
