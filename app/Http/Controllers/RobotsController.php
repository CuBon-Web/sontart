<?php

namespace App\Http\Controllers;

use App\models\website\Setting;

class RobotsController extends Controller
{
    public function index()
    {
        $base = rtrim(url('/'), '/');
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /crm',
            'Disallow: /admin',
            'Disallow: /api/',
            'Disallow: /clear-cache',
            'Disallow: /auth/',
            'Disallow: /account/',
            'Disallow: /payos/',
            'Disallow: /quickview/',
            'Disallow: /gio-hang',
            'Disallow: /thanh-toan',
            'Disallow: /dang-nhap',
            'Disallow: /dang-ky',
            'Disallow: /dat-hang-thanh-cong',
            'Disallow: /ket-qua-tim-kiem',
            'Disallow: /filter.html',
            'Disallow: /san-pham/so-sanh-san-pham',
            '',
            'Sitemap: ' . $base . '/sitemap.xml',
            '',
            '# Content guide for AI crawlers: ' . $base . '/llms.txt',
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function llms()
    {
        $setting = Setting::first();
        $company = $setting ? seo_text($setting->company ?? '') : config('app.name');
        $about = $setting ? seo_text($setting->webname ?? '') : '';
        $lines = [
            '# ' . ($company ?: config('app.name')),
            $about,
            '',
            '> Public pages are written in Vietnamese and English. The language switch stores the choice in the session. The same URL serves both languages. Structured data is JSON-LD and follows the active language.',
            '',
            '## Pages',
            '- Home: ' . route('home'),
            '- Products: ' . route('allProduct'),
            '- Art data: ' . route('artData'),
            '- Documents: ' . route('artDocuments'),
            '- Collection: ' . route('collectionIndex'),
            '- Courses: ' . route('courseIndex'),
            '- Events: ' . route('eventIndex'),
            '- About: ' . route('aboutUs'),
            '- Contact: ' . route('lienHe'),
            '- FAQ: ' . route('fag'),
            '',
            '## Machine-readable data',
            '- Sitemap: ' . url('/sitemap.xml'),
            '- Each public page includes JSON-LD for Organization, WebSite, and the page type: Product, Person, Course, Article, VisualArtwork, FAQPage, CollectionPage, BreadcrumbList, ItemList.',
            '- Language codes in the content are vi and en-US.',
            '- Prices are stored and charged in VND. English pages may show a USD estimate.',
            '',
            '## Do not index',
            '- /crm',
            '- /api/',
            '- /gio-hang',
            '- /thanh-toan',
            '- /dang-nhap',
            '- /dang-ky',
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
