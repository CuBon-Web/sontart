<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\artist\Artist;
use App\models\artist\ArtistCategory;
use App\models\artist\ArtistType;
use App\models\artist\ArtDocument;
use App\models\artist\ArtDocumentCategory;
use App\models\artist\ArtistPost;
use App\models\product\Product;

class ArtDataController extends Controller
{
    public function index()
    {
        $categories = ArtistCategory::where('status', 1)->orderBy('sort')->orderBy('id')->get();
        $types = ArtistType::where('status', 1)->orderBy('sort')->orderBy('id')->get();
        $artists = Artist::where('status', 1)->orderBy('featured', 'DESC')->orderBy('id', 'DESC')->get();

        $categories->each(function ($category) use ($types, $artists) {
            $category->setRelation('types', $types->where('category_slug', $category->slug)->values());
            $category->setRelation('artists', $artists->where('category', $category->slug)->values());
            $category->types->each(function ($type) use ($artists) {
                $type->setRelation('artists', $artists->where('type_cate', $type->slug)->values());
            });
        });

        $latestWorks = Product::query()
            ->where('cate_slug', 'tranh-son-mai')
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->limit(12)
            ->get(['id', 'name', 'slug', 'images', 'cate_slug', 'type_slug', 'artist_id']);
        $workArtistIds = $latestWorks->pluck('artist_id')->filter()->unique()->values();
        $workArtists = $workArtistIds->isEmpty()
            ? collect()
            : Artist::whereIn('id', $workArtistIds)->where('status', 1)->get(['id', 'name'])->keyBy('id');
        $latestWorks->each(function ($work) use ($workArtists) {
            $images = json_decode($work->images ?: '[]', true) ?: [];
            $work->thumb = $images[0] ?? '';
            $work->artist_name = optional($workArtists->get($work->artist_id))->name;
            $work->detail_url = route('detailProduct', [
                'cate' => $work->cate_slug,
                'type' => $work->type_slug ?: 'loai',
                'id' => $work->slug,
            ]);
        });

        return view('art.index', [
            'categories' => $categories,
            'types' => $types,
            'artists' => $artists,
            'featured' => $artists->firstWhere('featured', 1) ?: $artists->first(),
            'featuredArtists' => $artists->where('featured', 1)->values(),
            'countries' => $artists->map(function ($artist) {
                return languageName($artist->country);
            })->filter()->unique()->values(),
            'documents' => ArtDocument::with('cate')->where('status', 1)->orderBy('sort')->orderBy('id', 'DESC')->limit(6)->get(),
            'latestWorks' => $latestWorks,
        ]);
    }

    public function documents($slug = null)
    {
        $categories = ArtDocumentCategory::where('status', 1)->orderBy('sort')->orderBy('id')->get();
        $current = null;
        $query = ArtDocument::with('cate')->where('status', 1)->orderBy('sort')->orderBy('id', 'DESC');
        if ($slug) {
            $current = $categories->firstWhere('slug', $slug);
            if (!$current) {
                abort(404);
            }
            $query->where('category', $slug);
        }

        return view('art.documents', [
            'documents' => $query->get(),
            'categories' => $categories,
            'current' => $current,
        ]);
    }

    public function document($slug)
    {
        $document = ArtDocument::with('cate')->where(['slug' => $slug, 'status' => 1])->first();
        if (!$document) {
            abort(404);
        }

        return view('art.document', ['document' => $document]);
    }

    public function download($slug)
    {
        $document = ArtDocument::where(['slug' => $slug, 'status' => 1])->first();
        if (!$document || !$document->file_path || strpos($document->file_path, 'art-documents/') !== 0) {
            abort(404);
        }
        $base = realpath(storage_path('app/art-documents'));
        $full = realpath(storage_path('app/' . $document->file_path));
        $prefix = $base ? rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR : '';
        if (!$prefix || !$full || strpos($full, $prefix) !== 0 || !is_file($full)) {
            abort(404);
        }

        return response()->download($full, $document->file_name ?: basename($full));
    }

    public function detail($slug)
    {
        $artist = Artist::with(['cate', 'typeCate'])->where(['slug' => $slug, 'status' => 1])->first();
        if (!$artist) {
            abort(404);
        }
        $related = Artist::where('status', 1)
            ->where('id', '!=', $artist->id)
            ->where('category', $artist->category)
            ->limit(3)
            ->get();

        $posts = ArtistPost::where('artist_id', $artist->id)
            ->where('status', 1)
            ->orderBy('sort')
            ->orderBy('id', 'DESC')
            ->get();

        return view('art.detail', [
            'artist' => $artist,
            'works' => $artist->profileWorks(),
            'workGroups' => $artist->profileWorkGroups(getLanguage('uiSelectedWorks')),
            'exhibitions' => json_decode($artist->exhibitions ?: '[]', true) ?: [],
            'awards' => json_decode($artist->awards ?: '[]', true) ?: [],
            'related' => $related,
            'posts' => $posts,
        ]);
    }

    public function post($slug)
    {
        $post = ArtistPost::with(['artist' => function ($q) {
            $q->with(['cate', 'typeCate']);
        }])->where(['slug' => $slug, 'status' => 1])->first();
        if (!$post || !$post->artist || (int) $post->artist->status !== 1) {
            abort(404);
        }
        $more = ArtistPost::where('artist_id', $post->artist_id)
            ->where('status', 1)
            ->where('id', '!=', $post->id)
            ->orderBy('sort')
            ->orderBy('id', 'DESC')
            ->limit(4)
            ->get();

        return view('art.post', [
            'post' => $post,
            'artist' => $post->artist,
            'more' => $more,
        ]);
    }
}
