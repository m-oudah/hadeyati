<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $now = now()->toAtomString();

        $staticUrls = [
            ['loc' => route('home'),                   'lastmod' => $now, 'changefreq' => 'daily',   'priority' => '1.0'],
            ['loc' => route('gifts.index'),            'lastmod' => $now, 'changefreq' => 'daily',   'priority' => '0.9'],
            ['loc' => route('services.organizations'), 'lastmod' => $now, 'changefreq' => 'weekly',  'priority' => '0.8'],
            ['loc' => route('services.distributors'),  'lastmod' => $now, 'changefreq' => 'weekly',  'priority' => '0.8'],
            ['loc' => route('orders.track'),           'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact'),                'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        $itemUrls = Item::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at'])
            ->map(fn (Item $item) => [
                'loc' => route('gift.checkout', ['item' => $item->slug]),
                'lastmod' => ($item->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ])
            ->all();

        $urls = array_merge($staticUrls, $itemUrls);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
            $xml .= '    <changefreq>' . e($u['changefreq']) . "</changefreq>\n";
            $xml .= '    <priority>' . e($u['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
