<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\event\Event;
use App\models\event\EventCategory;

class EventController extends Controller
{
    private function published()
    {
        return Event::where('status', 1)->orderBy('id', 'DESC');
    }

    public function index()
    {
        $categories = EventCategory::where('status', 1)->orderBy('id', 'ASC')->get();
        $categories->each(function ($cate) {
            $cate->setRelation(
                'posts',
                $this->published()->where('category', $cate->slug)->limit(12)->get()
            );
        });

        $featured = $this->published()->where('home_status', 1)->limit(5)->get();
        if ($featured->isEmpty()) {
            $featured = $this->published()->limit(5)->get();
        }

        return view('event.index', [
            'categories' => $categories->filter(function ($cate) {
                $slug = mb_strtolower((string) $cate->slug, 'UTF-8');
                return !in_array($slug, ['khoa-hoc', 'khoa-hoc-son-mai', 'cac-khoa-hoc-son-mai'], true)
                    && $cate->posts->count() > 0;
            })->values(),
            'featured' => $featured,
            'notes' => $this->published()->limit(4)->get(),
        ]);
    }

    public function list($slug = null)
    {
        $categories = EventCategory::where('status', 1)->orderBy('id', 'ASC')->get();
        $active = null;
        if ($slug) {
            $active = $categories->firstWhere('slug', $slug);
            if (!$active) {
                abort(404);
            }
        }

        $posts = $this->published()->get();
        $years = $posts->map(function ($post) {
            return optional($post->created_at)->format('Y');
        })->filter()->unique()->sortDesc()->values();

        return view('event.list', [
            'posts' => $posts,
            'categories' => $categories,
            'years' => $years,
            'active' => $active,
        ]);
    }

    public function detail($slug)
    {
        $post = Event::where(['slug' => $slug, 'status' => 1])->first();
        if (!$post) {
            abort(404);
        }

        $related = $this->published()->where('id', '!=', $post->id)->limit(3)->get();

        return view('event.detail', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
