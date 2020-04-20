<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $search_data = $this->searchData();

        $has_search_data = $search_data->filter(function($element) {
            return $element->isNotEmpty(); 
        })->isNotEmpty();

        return view('admin.index')
                    ->with('title', 'Administration')
                    ->with('access_logs', \MrJohnMain\Nina\Helpers\Log::accessByUser())
                    ->with('colors', ['red', 'orange', 'yellow', 'green', 'teal', 'blue', 'lilac', 'indigo', 'purple', 'pink', 'brown', 'black'])
                    ->with('search_term', session('search_term'))
                    ->with('search_data', $search_data)
                    ->with('has_search_data', $has_search_data);
    }

    /**
     * Perform search and get the data
     * @return array
     */
    protected function searchData() {

        if($search_term = session('search_term')) {

            $users = \App\User::where('name', 'like', '%' . $search_term . '%')
                                        ->orWhere('email', 'like', '%' . $search_term . '%')
                                        ->orderby('name', 'asc')
                                        ->limit(50)
                                        ->get();

            $posts = \App\Post::where('name', 'like', '%' . $search_term . '%')
                                        ->orderby('name', 'asc')
                                        ->limit(50)
                                        ->get();

            $pages = \App\Page::where('name', 'like', '%' . $search_term . '%')
                                        ->orderby('name', 'asc')
                                        ->limit(50)
                                        ->get();

            $articles = \App\Article::where('name', 'like', '%' . $search_term . '%')
                                        ->orderby('name', 'asc')
                                        ->limit(50)
                                        ->get();

            $text = \App\Text::where('name', 'like', '%' . $search_term . '%')
                                        ->orWhere('reference', 'like', '%' . $search_term . '%')
                                        ->orderby('name', 'asc')
                                        ->limit(50)
                                        ->get();

            $faqs = \App\Faq::where('name', 'like', '%' . $search_term . '%')
                                        ->orderby('name', 'asc')
                                        ->limit(50)
                                        ->get();

            return collect([
                'users' => $users,
                'posts' => $posts,
                'pages' => $pages,
                'articles' => $articles,
                'text' => $text,
                'faqs' => $faqs
            ]);
        }

        return collect([
            'users' => false,
            'posts' => false,
            'pages' => false,
            'articles' => false,
            'text' => false,
            'faqs' => false
        ]);
    }
}
