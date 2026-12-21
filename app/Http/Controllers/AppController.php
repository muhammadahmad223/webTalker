<?php

namespace App\Http\Controllers;

use App\Models\Bot;
use Illuminate\Support\Str;

/**
 * Dashboard ke pages. Abhi login nahi hai, is liye saare bots dikhte hain.
 * Login banne ke baad yahan "sirf is user ke bots" ka filter lagega.
 */
class AppController extends Controller
{
    public function dashboard()
    {
        return view('app.dashboard', [
            'bots' => Bot::latest()->take(4)->get(),
            'botCount' => Bot::count(),
        ]);
    }

    public function chatbots()
    {
        return view('app.chatbots', ['bots' => Bot::latest()->get()]);
    }

    public function create()
    {
        return view('app.chatbot-create');
    }

    public function show(Bot $bot)
    {
        // <input type="color"> ko 7 character ka hex chahiye (#rrggbb)
        $color = $bot->theme_color;
        if (strlen($color) === 4) {
            $color = '#' . $color[1] . $color[1] . $color[2] . $color[2] . $color[3] . $color[3];
        }

        // Crawler ne har page ke aage "PAGE: url" likha tha, wahin se pages ki list
        $pages = collect(preg_split('/\R/', $bot->content))
            ->filter(fn ($line) => str_starts_with($line, 'PAGE: '))
            ->map(fn ($line) => substr($line, 6))
            ->values();

        return view('app.chatbot-show', [
            'bot' => $bot,
            'color' => $color,
            'embed' => '<script src="' . url('/widget.js') . '" data-bot="' . $bot->public_key . '"></script>',
            'pages' => $pages,
            'pageCount' => $pages->count(),
            'chars' => number_format(mb_strlen($bot->content)),
            'preview' => Str::limit($bot->content, 1500),
        ]);
    }
}
