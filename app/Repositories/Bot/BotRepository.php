<?php

namespace App\Repositories\Bot;

class BotRepository
{
  public $token;
  public $url;

  public function __construct()
  {
    $this->url   = config('services.telegram.webhook_url');
    $this->token = config('services.telegram.token');
  }

  public function setWebhook()
  {
    $response = \Http::get('https://api.telegram.org/bot'.$this->token.'/setwebhook?url=' . $this->url . '/api/telegram/');

    return $response;
  }

  public function sendMessage($chat_id, $text)
    {
        \Http::get("https://api.telegram.org/bot$this->token/sendMessage?chat_id=$chat_id&text=$text");
    }
}