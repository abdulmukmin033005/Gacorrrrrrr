<?php

namespace Tests\Feature;

use App\Models\Program;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TechnicalSeoAndHeadersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function createProgram(array $overrides = []): Program
    {
        Storage::disk('public')->put('programs/uji.jpg', 'fake-image');

        return Program::query()->create(array_merge([
            'nama' => 'Program Uji Teknis',
            'deskripsi' => 'Program untuk pengujian teknis SEO dan header.',
            'image' => 'programs/uji.jpg',
        ], $overrides));
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        return new DOMXPath($dom);
    }

    public function test_sitemap_returns_200_with_xml_content_type_and_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();

        $contentType = (string) $response->headers->get('Content-Type');
        $this->assertTrue(
            str_starts_with($contentType, 'application/xml') || str_starts_with($contentType, 'text/xml'),
            "Content-Type sitemap tidak XML: {$contentType}"
        );

        $xml = (string) $response->getContent();
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($xml);
        libxml_clear_errors();

        $this->assertTrue($loaded, 'Sitemap bukan XML yang valid.');
        $this->assertNotNull($dom->documentElement);
        $this->assertSame('urlset', $dom->documentElement->localName);
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $dom->documentElement->namespaceURI);
    }

    public function test_sitemap_contains_homepage_index_and_available_program_details_dynamically(): void
    {
        $program = $this->createProgram();

        $xml = (string) $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringContainsString('<loc>'.url('/').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('programs.index').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('programs.show', $program).'</loc>', $xml);
        $this->assertStringContainsString('<lastmod>'.$program->updated_at->toAtomString().'</lastmod>', $xml);

        $program->delete();

        $afterDelete = (string) $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString(route('programs.show', $program), $afterDelete);
        $this->assertStringContainsString('<loc>'.url('/').'</loc>', $afterDelete);
    }

    public function test_sitemap_excludes_api_create_and_edit_pages(): void
    {
        $program = $this->createProgram();

        $xml = (string) $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringNotContainsString(url('/api'), $xml);
        $this->assertStringNotContainsString('/api/', $xml);
        $this->assertStringNotContainsString(route('programs.create'), $xml);
        $this->assertStringNotContainsString(route('programs.edit', $program), $xml);
        $this->assertStringNotContainsString('/programs/create', $xml);
        $this->assertStringNotContainsString('/edit', $xml);
    }

    public function test_robots_txt_exists_and_has_expected_rules(): void
    {
        $path = public_path('robots.txt');

        $this->assertFileExists($path);

        $robots = (string) file_get_contents($path);

        $this->assertMatchesRegularExpression('/^User-agent:\s*\*$/m', $robots);
        $this->assertMatchesRegularExpression('/^Allow:\s*\/$/m', $robots);
        $this->assertMatchesRegularExpression('/^Disallow:\s*\/api\/$/m', $robots);
        $this->assertMatchesRegularExpression('/^Disallow:\s*\/programs\/create$/m', $robots);
        $this->assertMatchesRegularExpression('/^Disallow:\s*\/programs\/\*\/edit$/m', $robots);
        $this->assertMatchesRegularExpression('/^Sitemap:\s*http:\/\/127\.0\.0\.1:8000\/sitemap\.xml$/m', $robots);
    }

    public function test_security_headers_are_present_on_html_and_api_responses(): void
    {
        foreach (['/', '/api/programs'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');

            $permissions = (string) $response->headers->get('Permissions-Policy');
            foreach (['camera=()', 'microphone=()', 'geolocation=()', 'payment=()'] as $restriction) {
                $this->assertStringContainsString($restriction, $permissions);
            }
        }
    }

    public function test_force_https_false_does_not_redirect_http_requests(): void
    {
        config(['seo.force_https' => false]);

        $response = $this->get('http://localhost/programs');

        $response->assertOk();
        $response->assertHeaderMissing('Location');
    }

    public function test_force_https_true_redirects_http_when_not_in_local_environment(): void
    {
        config(['seo.force_https' => true]);

        $response = $this->get('http://localhost/programs?ref=uji');

        $response->assertStatus(301);
        $response->assertRedirect('https://localhost/programs?ref=uji');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_hsts_is_not_sent_over_http_even_when_enabled(): void
    {
        config([
            'seo.hsts' => true,
            'seo.hsts_max_age' => 31536000,
        ]);

        $response = $this->get('http://localhost/');

        $response->assertOk();
        $response->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_hsts_is_only_sent_on_https_when_enabled(): void
    {
        config([
            'seo.hsts' => false,
            'seo.hsts_max_age' => 31536000,
        ]);

        $this->get('https://localhost/')
            ->assertOk()
            ->assertHeaderMissing('Strict-Transport-Security');

        config([
            'seo.hsts' => true,
            'seo.hsts_max_age' => 31536000,
        ]);

        $this->get('https://localhost/')
            ->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_canonical_and_og_url_exclude_query_parameters_on_public_pages(): void
    {
        $program = $this->createProgram();

        $cases = [
            ['/programs?utm_source=uji', route('programs.index')],
            ['/programs/'.$program->id.'?ref=uji', route('programs.show', $program)],
            ['/?utm_source=uji', url('/')],
        ];

        foreach ($cases as [$uri, $expectedCanonical]) {
            $xpath = $this->xpath((string) $this->get($uri)->assertOk()->getContent());

            $canonical = $xpath->query('//link[@rel="canonical"]')->item(0);
            $ogUrl = $xpath->query('//meta[@property="og:url"]')->item(0);

            $this->assertNotNull($canonical, "Canonical hilang untuk {$uri}");
            $this->assertNotNull($ogUrl, "og:url hilang untuk {$uri}");
            $this->assertSame($expectedCanonical, $canonical->getAttribute('href'));
            $this->assertSame($expectedCanonical, $ogUrl->getAttribute('content'));
            $this->assertStringNotContainsString('?', $canonical->getAttribute('href'));
        }
    }

    public function test_frontend_assets_load_once_and_images_have_dimensions(): void
    {
        $program = $this->createProgram();

        $html = (string) $this->get(route('programs.index'))->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $this->assertSame(1, $xpath->query('//link[@rel="stylesheet" and contains(@href,"css/programs.css")]')->length);
        $this->assertSame(1, $xpath->query('//script[contains(@src,"js/programs.js") and @defer]')->length);
        $this->assertSame(0, $xpath->query('//style')->length);
        $this->assertSame(0, $xpath->query('//script[not(@src)]')->length);

        $images = $xpath->query('//img');
        $this->assertGreaterThan(0, $images->length);
        foreach ($images as $image) {
            $this->assertNotSame('', $image->getAttribute('width'));
            $this->assertNotSame('', $image->getAttribute('height'));
        }

        $showHtml = (string) $this->get(route('programs.show', $program))->assertOk()->getContent();
        $showXpath = $this->xpath($showHtml);
        $hero = $showXpath->query('//main//img[contains(@class,"detail-image")]')->item(0);

        $this->assertNotNull($hero);
        $this->assertSame('eager', $hero->getAttribute('loading'));
        $this->assertSame('high', $hero->getAttribute('fetchpriority'));
        $this->assertSame('1200', $hero->getAttribute('width'));
        $this->assertSame('675', $hero->getAttribute('height'));
        $this->assertSame(1, $showXpath->query('//link[@rel="stylesheet" and contains(@href,"css/programs.css")]')->length);
        $this->assertSame(0, $showXpath->query('//script')->length);
    }
}
