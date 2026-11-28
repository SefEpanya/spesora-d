<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * Contrôleur SitemapController
 *
 * Génère dynamiquement le fichier sitemap.xml multilingue (FR / EN) pour les moteurs de recherche.
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            [
                'fr' => url('/'),
                'en' => url('/en'),
                'priority' => '1.0',
                'changefreq' => 'weekly',
            ],
            [
                'fr' => url('/services'),
                'en' => url('/en/services'),
                'priority' => '0.9',
                'changefreq' => 'monthly',
            ],
            [
                'fr' => url('/diagnostic'),
                'en' => url('/en/diagnostic'),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ],
        ];

        $lastmod = now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($urls as $entry) {
            foreach (['fr', 'en'] as $lang) {
                $loc = htmlspecialchars($entry[$lang], ENT_XML1, 'UTF-8');
                $frHref = htmlspecialchars($entry['fr'], ENT_XML1, 'UTF-8');
                $enHref = htmlspecialchars($entry['en'], ENT_XML1, 'UTF-8');

                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>{$entry['changefreq']}</changefreq>\n";
                $xml .= "    <priority>{$entry['priority']}</priority>\n";
                $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"fr\" href=\"{$frHref}\" />\n";
                $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$enHref}\" />\n";
                $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$frHref}\" />\n";
                $xml .= "  </url>\n";
            }
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
