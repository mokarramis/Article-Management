<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Repositories\Bot\BotRepository;
use Illuminate\Http\Request;

class BotController extends Controller
{

    public function __construct(public BotRepository $botRepository)
    {
        
    }
    public function setWebhook()
    {
        $response = $this->botRepository->setWebhook();

        return $response;
    }

    public function getData(Request $request)
    {
        $data    = $request->all();
        $text    = $data['message']['text'];
        $chat_id = $data['message']['chat']['id'];

        if ($text == '/start') {
            $welcome = "📚 Hi, This is articles bot. if you want to see the lists of all available articles please write 'articles'";
            $this->botRepository->sendMessage($chat_id, $welcome);

            return ;
        }

        if ($text == 'articles') {
            $articles = Article::query()->where('status', 'published')->paginate(10);
            $message = "📚 articles title:\n\n";
            foreach ($articles as $article) {
                $message .= "🔹 " . $article->title . "\n";
            }
            $this->botRepository->sendMessage($chat_id, $message);

            return ;
        }

        $this->botRepository->sendMessage($chat_id, 'nothing');
    }
}
