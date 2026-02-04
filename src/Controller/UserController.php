<?php

namespace App\Controller;

use App\Service\MessageService;

class UserController
{
    private MessageService $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function index(): void 
    {  
        $message = $this->messageService->getMessage();     
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>PHP DI Demo</title>
            <style>
                body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f2f5; }
                .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
                h1 { color: #1a73e8; }
                p { color: #5f6368; font-size: 1.2rem; }
            </style>
        </head>
        <body>
            <div class="card">
                <h1>DI Container Demo</h1>
                <p>$message</p>
            </div>
        </body>
        </html>
        HTML;
    }
}
