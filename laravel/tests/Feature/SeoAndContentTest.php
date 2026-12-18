<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\Item;
use App\Models\User;
use DOMDocument;
use DOMNode;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeoAndContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();

        return new DOMXPath($dom);
    }

    private function node(DOMXPath $xpath, string $query): ?DOMNode
    {
        $nodes = $xpath->query($query);

        if ($nodes === false || $nodes->length === 0) {
            return null;
        }

        return $nodes->item(0);
    }

    private function attribute(DOMXPath $xpath, string $query, string $attribute): string
    {
        $node = $this->node($xpath, $query);

        $this->assertNotNull($node, "Elemen untuk query [$query] tidak ditemukan.");

        return $node->getAttribute($attribute);
    }

    private function text(DOMXPath $xpath, string $query): string
    {
        $node = $this->node($xpath, $query);

        $this->assertNotNull($node, "Elemen untuk query [$query] tidak ditemukan.");

        return trim((string) preg_replace('/\s+/', ' ', $node->textContent));
    }

    private function assertSharedDocument(DOMXPath $xpath): void
    {
        $this->assertSame('id', $this->attribute($xpath, '//html', 'lang'));
        $this->assertSame(1, $xpath->query('//header[contains(@class,"site-header")]')->length);
        $this->assertSame(1, $xpath->query('//nav[@aria-label="Navigasi utama"]')->length);
        $this->assertSame(1, $xpath->query('//main[@id="main-content"]')->length);
        $this->assertSame(1, $xpath->query('//footer[contains(@class,"site-footer")]')->length);
        $this->assertSame(1, $xpath->query('//a[contains(@class,"skip-link") and @href="#main-content"]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="icon" and @href="' . asset('favicon.svg') . '"]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="icon" and @href="' . asset('favicon.ico') . '"]')->length);
    }

    private function assertSocialMeta(DOMXPath $xpath): void
    {
        foreach (['og:title', 'og:description', 'og:url', 'og:image', 'og:type', 'og:site_name', 'og:locale'] as $property) {
            $meta = $this->node($xpath, '//meta[@property="' . $property . '"]');

            $this->assertNotNull($meta, "Meta $property tidak ditemukan.");
            $this->assertNotSame('', trim($meta->getAttribute('content')), "Meta $property kosong.");
        }

        foreach (['twitter:card', 'twitter:title', 'twitter:description', 'twitter:image'] as $name) {
            $meta = $this->node($xpath, '//meta[@name="' . $name . '"]');

            $this->assertNotNull($meta, "Meta $name tidak ditemukan.");
            $this->assertNotSame('', trim($meta->getAttribute('content')), "Meta $name kosong.");
        }
    }

    private function createProgram(array $overrides = []): Program
    {
        return Program::query()->create(array_merge([
            'nama' => 'Bank Sampah Komunitas',
            'deskripsi' => 'Program pengelolaan sampah organik dan anorganik untuk lingkungan yang lebih bersih.',
            'image' => 'programs/bank-sampah.jpg',
        ], $overrides));
    }

    public function test_homepage_uses_shared_layout_with_branding_and_seo_metadata(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $html = $response->getContent();
        $xpath = $this->xpath($html);

        $this->assertSharedDocument($xpath);
        $this->assertSocialMeta($xpath);

        $this->assertStringContainsString('Barterin', $this->text($xpath, '//title'));
        $this->assertNotSame('', trim($this->attribute($xpath, '//meta[@name="description"]', 'content')));
        $this->assertSame(url('/'), $this->attribute($xpath, '//link[@rel="canonical"]', 'href'));
        $this->assertStringContainsString('index, follow', $this->attribute($xpath, '//meta[@name="robots"]', 'content'));

        $this->assertSame(1, $xpath->query('//main//h1')->length);
        $this->assertStringContainsString('Barangmu punya nilai', $this->text($xpath, '//main//h1'));
        $this->assertSame(1, $xpath->query('//main//a[@href="' . route('programs.index') . '"]')->length);

        $this->assertSame(0, $xpath->query('//style')->length);
        $this->assertStringNotContainsString('@vite', $html);
        $this->assertStringNotContainsString("Let's get started", $html);
        $this->assertStringContainsString('<title>Barterin - Tukar Barang dengan Mudah</title>', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
    }

    public function test_homepage_shows_live_barter_listings_and_counts(): void
    {
        $user = User::factory()->create(['name' => 'Ayu']);
        Item::query()->create([
            'user_id' => $user->id,
            'nama' => 'Sepeda Lipat',
            'deskripsi' => 'Sepeda lipat kondisi baik.',
            'barang_dicari' => 'Tas hiking',
            'status' => 'open',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('Sepeda Lipat')
            ->assertSeeText('Tas hiking')
            ->assertSeeText('Ayu')
            ->assertSee('<strong id="total-listings">1</strong>', false)
            ->assertSee('<strong id="open-listings">1</strong>', false)
            ->assertSee('<strong id="traded-listings">0</strong>', false);
    }

    public function test_homepage_also_displays_catalog_programs_with_images_and_counts(): void
    {
        Storage::disk('public')->put('programs/mobil-f1.jpg', 'fake-image');
        $program = $this->createProgram([
            'nama' => 'Mobil F1',
            'deskripsi' => 'Koleksi diecast mobil F1 edisi 2024.',
            'image' => 'programs/mobil-f1.jpg',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('Mobil F1')
            ->assertSeeText('Koleksi diecast mobil F1 edisi 2024.')
            ->assertSee('storage/programs/mobil-f1.jpg')
            ->assertSee(route('programs.show', $program))
            ->assertSee('id="fanDeck"', false)
            ->assertSee('js/home-deck.js')
            ->assertSee('<strong id="total-listings">1</strong>', false)
            ->assertSee('<strong id="open-listings">1</strong>', false);
    }

    public function test_programs_index_renders_database_records_server_side_with_detail_links_and_image_attributes(): void
    {
        Storage::disk('public')->put('programs/bank-sampah.jpg', 'fake-image');
        $program = $this->createProgram();

        $response = $this->get(route('programs.index'));
        $response->assertOk();

        $html = $response->getContent();
        $xpath = $this->xpath($html);

        $this->assertSharedDocument($xpath);
        $this->assertSocialMeta($xpath);

        $this->assertStringContainsString('Katalog Barang Barter', $this->text($xpath, '//title'));
        $this->assertNotSame('', trim($this->attribute($xpath, '//meta[@name="description"]', 'content')));
        $this->assertSame(route('programs.index'), $this->attribute($xpath, '//link[@rel="canonical"]', 'href'));
        $this->assertStringContainsString('index, follow', $this->attribute($xpath, '//meta[@name="robots"]', 'content'));

        $cards = $xpath->query('//div[@id="programList"]//article[contains(concat(" ", normalize-space(@class), " "), " program-card ")]');
        $this->assertSame(1, $cards->length);
        $this->assertSame($program->nama, $this->text($xpath, '//div[@id="programList"]//article//h3'));
        $this->assertStringContainsString($program->deskripsi, $this->text($xpath, '//div[@id="programList"]//article//p'));

        $detailLink = $this->node($xpath, '//div[@id="programList"]//a[@href="' . route('programs.show', $program) . '"]');
        $this->assertNotNull($detailLink);
        $this->assertStringContainsString('Lihat detail', $detailLink->textContent);

        $image = $this->node($xpath, '//div[@id="programList"]//article//img');
        $this->assertNotNull($image);
        $this->assertStringContainsString($program->nama, $image->getAttribute('alt'));
        $this->assertSame('640', $image->getAttribute('width'));
        $this->assertSame('360', $image->getAttribute('height'));
        $this->assertSame('lazy', $image->getAttribute('loading'));
        $this->assertStringContainsString('storage/programs/bank-sampah.jpg', $image->getAttribute('src'));

        foreach (['refreshButton', 'feedback', 'programList'] as $id) {
            $this->assertSame(1, $xpath->query('//*[@id="' . $id . '"]')->length, "Elemen #$id hilang.");
        }

        $this->assertSame(0, $xpath->query('//form[@id="programForm"]')->length);
        $this->assertNotNull($this->node($xpath, '//main//a[@href="' . route('programs.create') . '"]'));
    }

    public function test_programs_index_shows_empty_state_without_programs(): void
    {
        $response = $this->get(route('programs.index'));
        $response->assertOk();

        $xpath = $this->xpath($response->getContent());

        $this->assertSame(0, $xpath->query('//div[@id="programList"]//article')->length);

        $emptyState = $this->node($xpath, '//div[@id="programList"]//p[contains(@class,"empty-state")]');
        $this->assertNotNull($emptyState);
        $this->assertStringContainsString('Belum ada barang yang ditawarkan', $emptyState->textContent);
        $this->assertSame(1, $xpath->query('//script[contains(@src,"js/programs.js")]')->length);
    }

    public function test_program_detail_uses_program_name_as_h1_and_complete_seo_image_metadata(): void
    {
        Storage::disk('public')->put('programs/bank-sampah.jpg', 'fake-image');
        $program = $this->createProgram([
            'deskripsi' => 'Program pengelolaan sampah organik dan anorganik untuk lingkungan yang lebih bersih. '
                . str_repeat('Kegiatan meliputi pemilahan, pengomposan, dan edukasi warga. ', 4),
        ]);

        $response = $this->get(route('programs.show', $program));
        $response->assertOk();

        $html = $response->getContent();
        $xpath = $this->xpath($html);

        $this->assertSharedDocument($xpath);
        $this->assertSocialMeta($xpath);

        $this->assertSame(1, $xpath->query('//main//h1')->length);
        $this->assertSame($program->nama, $this->text($xpath, '//main//h1'));

        $this->assertStringContainsString($program->nama, $this->text($xpath, '//title'));

        $description = $this->attribute($xpath, '//meta[@name="description"]', 'content');
        $this->assertNotSame('', trim($description));
        $this->assertLessThanOrEqual(160, mb_strlen($description));
        $this->assertStringContainsString('Program pengelolaan sampah', $description);

        $this->assertSame(route('programs.show', $program), $this->attribute($xpath, '//link[@rel="canonical"]', 'href'));
        $this->assertSame('article', $this->attribute($xpath, '//meta[@property="og:type"]', 'content'));
        $this->assertStringContainsString('storage/programs/bank-sampah.jpg', $this->attribute($xpath, '//meta[@property="og:image"]', 'content'));

        $this->assertSame('Deskripsi Barang', $this->text($xpath, '//main//article//h2'));
        $this->assertNotNull($this->node($xpath, '//nav[@aria-label="Breadcrumb"]'));
        $this->assertNotNull($this->node($xpath, '//main//article//a[@href="' . route('programs.index') . '"]'));
        $this->assertNull($this->node($xpath, '//main//article//a[@href="' . route('programs.edit', $program) . '"]'));

        $image = $this->node($xpath, '//main//article//img[contains(@class,"detail-image")]');
        $this->assertNotNull($image);
        $this->assertStringContainsString($program->nama, $image->getAttribute('alt'));
        $this->assertSame('1200', $image->getAttribute('width'));
        $this->assertSame('675', $image->getAttribute('height'));
        $this->assertSame('eager', $image->getAttribute('loading'));
        $this->assertSame('high', $image->getAttribute('fetchpriority'));
    }

    public function test_program_detail_falls_back_to_default_image_when_file_is_missing(): void
    {
        $program = $this->createProgram(['image' => 'programs/tidak-ada.jpg']);

        $response = $this->get(route('programs.show', $program));
        $response->assertOk();

        $xpath = $this->xpath($response->getContent());
        $image = $this->node($xpath, '//main//article//img[contains(@class,"detail-image")]');

        $this->assertNotNull($image);
        $this->assertStringContainsString('images/default-program.svg', $image->getAttribute('src'));
        $this->assertSame('1200', $image->getAttribute('width'));
        $this->assertSame('675', $image->getAttribute('height'));
    }

    public function test_create_page_has_noindex_metadata_and_accessible_form(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('programs.create'));
        $response->assertOk();

        $xpath = $this->xpath($response->getContent());

        $this->assertSharedDocument($xpath);
        $this->assertSocialMeta($xpath);

        $this->assertStringContainsString('Tambah Barang Barter', $this->text($xpath, '//title'));
        $this->assertNotSame('', trim($this->attribute($xpath, '//meta[@name="description"]', 'content')));
        $this->assertSame('noindex, nofollow', $this->attribute($xpath, '//meta[@name="robots"]', 'content'));
        $this->assertSame(0, $xpath->query('//link[@rel="canonical"]')->length);
        $this->assertSame('Tambah Barang Barter', $this->text($xpath, '//main//h1'));

        $this->assertNotNull($this->node($xpath, '//form[@action="' . route('programs.store') . '" and @method="POST" and @enctype="multipart/form-data"]'));
        $this->assertNotNull($this->node($xpath, '//form[@action="' . route('programs.store') . '"]//input[@type="hidden" and @name="_token"]'));

        foreach (['nama', 'deskripsi', 'image'] as $field) {
            $this->assertSame(1, $xpath->query('//label[@for="' . $field . '"]')->length, "Label $field hilang atau tidak terhubung.");
            $this->assertSame(1, $xpath->query('//*[@id="' . $field . '"]')->length, "Input $field hilang.");
        }

        $this->assertSame(1, $xpath->query('//main//form//button[@type="submit"]')->length);
    }

    public function test_edit_page_has_noindex_metadata_preserves_form_contract_and_image_preview(): void
    {
        Storage::disk('public')->put('programs/bank-sampah.jpg', 'fake-image');
        $owner = User::factory()->create();
        $program = $this->createProgram(['user_id' => $owner->id]);

        $response = $this->actingAs($owner)->get(route('programs.edit', $program));
        $response->assertOk();

        $xpath = $this->xpath($response->getContent());

        $this->assertSharedDocument($xpath);
        $this->assertSocialMeta($xpath);

        $this->assertStringContainsString('Edit ' . $program->nama, $this->text($xpath, '//title'));
        $this->assertNotSame('', trim($this->attribute($xpath, '//meta[@name="description"]', 'content')));
        $this->assertSame('noindex, nofollow', $this->attribute($xpath, '//meta[@name="robots"]', 'content'));
        $this->assertSame(0, $xpath->query('//link[@rel="canonical"]')->length);
        $this->assertSame('Edit Barang', $this->text($xpath, '//main//h1'));

        $this->assertNotNull($this->node($xpath, '//form[@action="' . route('programs.update', $program) . '" and @method="POST" and @enctype="multipart/form-data"]'));
        $this->assertNotNull($this->node($xpath, '//form[@action="' . route('programs.update', $program) . '"]//input[@type="hidden" and @name="_method" and @value="PUT"]'));
        $this->assertNotNull($this->node($xpath, '//form[@action="' . route('programs.update', $program) . '"]//input[@type="hidden" and @name="_token"]'));

        foreach (['nama', 'deskripsi', 'image'] as $field) {
            $this->assertSame(1, $xpath->query('//label[@for="' . $field . '"]')->length, "Label $field hilang atau tidak terhubung.");
            $this->assertSame(1, $xpath->query('//*[@id="' . $field . '"]')->length, "Input $field hilang.");
        }

        $this->assertSame($program->nama, $this->attribute($xpath, '//input[@id="nama"]', 'value'));
        $this->assertStringContainsString($program->deskripsi, $this->text($xpath, '//textarea[@id="deskripsi"]'));

        $preview = $this->node($xpath, '//figure[contains(@class,"current-image")]//img');
        $this->assertNotNull($preview);
        $this->assertStringContainsString($program->nama, $preview->getAttribute('alt'));
        $this->assertSame('320', $preview->getAttribute('width'));
        $this->assertSame('180', $preview->getAttribute('height'));
        $this->assertSame('lazy', $preview->getAttribute('loading'));
        $this->assertStringContainsString('storage/programs/bank-sampah.jpg', $preview->getAttribute('src'));
    }

    public function test_create_form_renders_accessible_errors_after_failed_validation(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->from(route('programs.create'))
            ->followingRedirects()
            ->post(route('programs.store'), []);

        $response->assertOk();

        $xpath = $this->xpath($response->getContent());

        foreach (['nama', 'deskripsi', 'image'] as $field) {
            $input = $this->node($xpath, '//*[@id="' . $field . '"]');
            $this->assertNotNull($input);
            $this->assertSame('true', $input->getAttribute('aria-invalid'));
            $this->assertStringContainsString($field . '-error', $input->getAttribute('aria-describedby'));

            $error = $this->node($xpath, '//p[@id="' . $field . '-error" and @role="alert"]');
            $this->assertNotNull($error);
            $this->assertNotSame('', trim($error->textContent));
        }
    }

    public function test_program_metadata_with_ampersand_is_escaped_once(): void
    {
        $program = $this->createProgram([
            'nama' => 'Bank Sampah & Komunitas',
            'deskripsi' => 'Program lingkungan & sosial untuk warga.',
        ]);

        $html = (string) $this->get(route('programs.show', $program))->assertOk()->getContent();
        $xpath = $this->xpath($html);

        $this->assertStringNotContainsString('&amp;amp;', $html);
        $this->assertStringContainsString('<title>Bank Sampah &amp; Komunitas | Barterin</title>', $html);
        $this->assertSame('Bank Sampah & Komunitas | Barterin', $this->text($xpath, '//title'));
        $this->assertSame('Bank Sampah & Komunitas | Barterin', $this->attribute($xpath, '//meta[@property="og:title"]', 'content'));
        $this->assertSame('Bank Sampah & Komunitas | Barterin', $this->attribute($xpath, '//meta[@name="twitter:title"]', 'content'));
        $this->assertStringContainsString('Program lingkungan & sosial', $this->attribute($xpath, '//meta[@name="description"]', 'content'));
        $this->assertStringContainsString('Program lingkungan & sosial', $this->attribute($xpath, '//meta[@property="og:description"]', 'content'));
    }

    public function test_brand_assets_are_valid_and_present(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertStringContainsString('<svg', (string) file_get_contents(public_path('favicon.svg')));

        $ico = (string) file_get_contents(public_path('favicon.ico'));
        $this->assertGreaterThan(22, strlen($ico));
        $this->assertSame("\x00\x00\x01\x00", substr($ico, 0, 4));

        $ogImage = getimagesize(public_path('images/og-default.png'));
        $this->assertIsArray($ogImage);
        $this->assertSame(1200, $ogImage[0]);
        $this->assertSame(630, $ogImage[1]);
    }
}
