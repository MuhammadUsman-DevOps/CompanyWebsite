<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CaseStudy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    private function xmlResponse(string $xml): Response
    {
        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function formatDate($dt): string
    {
        return Carbon::parse($dt)->toAtomString();
    }

    private function urlTag(string $loc, ?string $lastmod = null, ?string $changefreq = null, ?string $priority = null): string
    {
        $loc = htmlspecialchars($loc, ENT_XML1);

        $xml  = "  <url>\n";
        $xml .= "    <loc>{$loc}</loc>\n";
        if ($lastmod)   $xml .= "    <lastmod>" . $this->formatDate($lastmod) . "</lastmod>\n";
        if ($changefreq) $xml .= "    <changefreq>{$changefreq}</changefreq>\n";
        if ($priority)  $xml .= "    <priority>{$priority}</priority>\n";
        $xml .= "  </url>\n";

        return $xml;
    }

    private function sitemapTag(string $loc, ?string $lastmod = null): string
    {
        $loc = htmlspecialchars($loc, ENT_XML1);

        $xml  = "  <sitemap>\n";
        $xml .= "    <loc>{$loc}</loc>\n";
        if ($lastmod) $xml .= "    <lastmod>" . $this->formatDate($lastmod) . "</lastmod>\n";
        $xml .= "  </sitemap>\n";

        return $xml;
    }

    public function index(): Response
    {
        Cache::forget('sitemap:index');
        Cache::forget('sitemap:blogs');

        return Cache::remember('sitemap:index', now()->addHours(6), function () {

            $base = "https://devlints.com";
            $lastBlog = Blog::query()
                ->whereNotNull('published_at')
                ->orderByDesc('updated_at')
                ->value('updated_at');

            $lastmodPages = now();
            $lastmodBlogs = $lastBlog ?: now();

            $xml  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
            $xml .= "<sitemapindex xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
            $xml .= $this->sitemapTag("{$base}/sitemap-pages.xml", $lastmodPages);
            $xml .= $this->sitemapTag("{$base}/sitemap-blogs.xml", $lastmodBlogs);
            $xml .= "</sitemapindex>\n";

            return $this->xmlResponse($xml);
        });
    }

    public function pages(): Response
    {
        Cache::forget('sitemap:index');
        Cache::forget('sitemap:blogs');

        return Cache::remember('sitemap:pages', now()->addHours(12), function () {
            $base = "https://devlints.com";
            $now  = now();

            $staticPages = [
                ['loc' => "{$base}/",                            'changefreq' => 'weekly',  'priority' => '1.0'],
                ['loc' => "{$base}/field-service",               'changefreq' => 'monthly', 'priority' => '0.9'],
                ['loc' => "{$base}/logistics",                   'changefreq' => 'monthly', 'priority' => '0.9'],
                ['loc' => "{$base}/commerce",                    'changefreq' => 'monthly', 'priority' => '0.9'],
                ['loc' => "{$base}/automations",                 'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => "{$base}/services",                    'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => "{$base}/work",                        'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => "{$base}/work/uk-tree-care-platform",  'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => "{$base}/dedicated-team",              'changefreq' => 'monthly', 'priority' => '0.6'],
                ['loc' => "{$base}/about-us",                    'changefreq' => 'monthly', 'priority' => '0.6'],
                ['loc' => "{$base}/contact-us",                  'changefreq' => 'monthly', 'priority' => '0.8'],
                ['loc' => "{$base}/products",                    'changefreq' => 'monthly', 'priority' => '0.5'],
                ['loc' => "{$base}/careers",                     'changefreq' => 'monthly', 'priority' => '0.4'],
                ['loc' => "{$base}/blogs",                       'changefreq' => 'weekly',  'priority' => '0.5'],
                ['loc' => "{$base}/privacy-policy",              'changefreq' => 'yearly',  'priority' => '0.2'],
                ['loc' => "{$base}/terms-conditions",            'changefreq' => 'yearly',  'priority' => '0.2'],
            ];

            $all = $staticPages;

            // Case studies managed in the admin
            CaseStudy::query()->whereNotNull('slug')->select(['slug', 'updated_at'])->get()
                ->each(function ($cs) use (&$all, $base) {
                    $all[] = ['loc' => "{$base}/case-study/{$cs->slug}", 'changefreq' => 'monthly', 'priority' => '0.6', 'lastmod' => $cs->updated_at];
                });

            $xml  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
            $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

            foreach ($all as $item) {
                $xml .= $this->urlTag(
                    $item['loc'],
                    $item['lastmod'] ?? $now, // static pages lastmod
                    $item['changefreq'] ?? null,
                    $item['priority'] ?? null
                );
            }

            $xml .= "</urlset>\n";

            return $this->xmlResponse($xml);
        });
    }

    public function blogs(): Response
    {
        Cache::forget('sitemap:index');
        Cache::forget('sitemap:blogs');

        return Cache::remember('sitemap:blogs', now()->addHours(6), function () {
            $base = "https://devlints.com";

            $xml  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
            $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

            Blog::query()
                ->whereNotNull('published_at')
                ->orderByDesc('published_at')
                ->select(['slug', 'updated_at', 'published_at', 'canonical_url'])
                ->chunk(500, function ($blogs) use (&$xml, $base) {
                    foreach ($blogs as $blog) {
                        $loc = $blog->canonical_url ?: "{$base}/blog/{$blog->slug}";
                        $lastmod = $blog->updated_at ?: $blog->published_at;

                        $xml .= $this->urlTag(
                            $loc,
                            $lastmod,
                            'weekly',
                            '0.6'
                        );
                    }
                });

            $xml .= "</urlset>\n";

            return $this->xmlResponse($xml);
        });
    }
}
