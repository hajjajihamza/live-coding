<?php

namespace App\Service;

class MessageService
{
    private string $message;

    public function __construct(string $message = "Hello from MessageService with Dependency Injection!")
    {
        $this->message = $message;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
