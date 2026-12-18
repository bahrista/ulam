<?php

namespace Tests\Feature;

use App\Support\UlamContent;
use Tests\TestCase;

class PublicFrontendTest extends TestCase
{
    public function test_home_and_static_pages_render_successfully_without_business_line(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('ULAM · PROTEIN FROM INDONESIAN WATERS')
            ->assertSee('OFFICIAL COMPANY PROFILE VIDEO')
            ->assertSee('CEO MESSAGE')
            ->assertSee('info@ulam.id')
            ->assertSee('/assets/images/Certifications/msc.png')
            ->assertSee('/assets/images/Certifications/proper.png')
            ->assertDontSee('/business-line');

        $this->get('/about')
            ->assertOk()
            ->assertSee('ABOUT ULAM')
            ->assertDontSee('/business-line');

        $this->get('/products')
            ->assertOk()
            ->assertSee('Certified Seafood Across Every Segment')
            ->assertDontSee('/business-line');

        $this->get('/products?category=canned-tuna')->assertOk()->assertSee('Tuna Royale');
        $this->get('/insight/sustainability')->assertOk()->assertSee('SUSTAINABILITY ACTION');
        $this->get('/insight/recipe')->assertOk()->assertSee('Ulam Tuna Fried Rice');
        $this->get('/insight/article')->assertOk()->assertSee('Inside Ulam’s End-to-End Indonesian Seafood Value Chain');

        $this->get('/partner')
            ->assertOk()
            ->assertSee('Partner Directly with Ulam')
            ->assertDontSee('/business-line');
    }

    public function test_business_line_routes_are_removed(): void
    {
        $this->get('/business-line')->assertNotFound();
        $this->get('/business-line/spfi')->assertNotFound();
    }

    public function test_all_product_recipe_and_article_detail_routes_render(): void
    {
        foreach (UlamContent::products() as $product) {
            $this->get('/products/'.$product['slug'])
                ->assertOk()
                ->assertSee($product['name']);
        }

        foreach (UlamContent::recipes() as $recipe) {
            $this->get('/insight/recipe/'.$recipe['slug'])
                ->assertOk()
                ->assertSee($recipe['title']['en']);
        }

        foreach (UlamContent::articles() as $article) {
            $this->get('/insight/article/'.$article['slug'])
                ->assertOk()
                ->assertSee($article['title']['en']);
        }
    }

    public function test_invalid_slugs_return_404(): void
    {
        $this->get('/products/not-a-product')->assertNotFound();
        $this->get('/insight/recipe/not-a-recipe')->assertNotFound();
        $this->get('/insight/article/not-an-article')->assertNotFound();
    }

    public function test_all_referenced_assets_exist_on_disk(): void
    {
        foreach (UlamContent::site()['assets'] ?? [] as $assetPath) {
            $this->assertTrue(UlamContent::assetExists($assetPath), "Missing site asset: {$assetPath}");
        }

        foreach (UlamContent::products() as $product) {
            $this->assertTrue(UlamContent::assetExists($product['img']), "Missing product image: {$product['img']}");
        }

        foreach (UlamContent::certifications() as $cert) {
            $this->assertNotSame('/assets/images/Certifications/dummy.jpg', $cert['logo'], "Placeholder logo still used for: {$cert['code']}");
            $this->assertTrue(UlamContent::assetExists($cert['logo']), "Missing cert logo: {$cert['logo']}");
        }

        foreach (UlamContent::recipes() as $recipe) {
            $this->assertTrue(UlamContent::assetExists($recipe['img']), "Missing recipe image: {$recipe['img']}");
        }

        foreach (UlamContent::articles() as $article) {
            $this->assertTrue(UlamContent::assetExists($article['img']), "Missing article image: {$article['img']}");
        }

        foreach (UlamContent::comproChapters() as $chapter) {
            $this->assertTrue(UlamContent::assetExists($chapter['img']), "Missing chapter image: {$chapter['img']}");
        }
    }

    public function test_locale_switching_persists_in_session_across_pages(): void
    {
        $this->from('/')
            ->post('/locale/id')
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'id');

        $this->withSession(['locale' => 'id'])
            ->get('/')
            ->assertOk()
            ->assertSee('ULAM · PROTEIN PERAIRAN NUSANTARA')
            ->assertSee('PESAN DIREKTUR UTAMA')
            ->assertSee('Jadi Mitra Kami');

        $this->withSession(['locale' => 'id'])
            ->get('/about')
            ->assertOk()
            ->assertSee('TENTANG ULAM');

        $this->from('/about')
            ->post('/locale/en')
            ->assertRedirect('/about')
            ->assertSessionHas('locale', 'en');
    }

    public function test_partner_form_supports_query_prefill_validation_and_submission(): void
    {
        $this->get('/partner?type=horeca&product=Frozen+Tilapia+Fillet')
            ->assertOk()
            ->assertSee('value="horeca" class="sr-only partner-type-radio" checked', false)
            ->assertSee('value="Frozen Tilapia Fillet" selected', false);

        $this->from('/partner')
            ->post('/partner', [])
            ->assertRedirect('/partner')
            ->assertSessionHasErrors(['partner_type', 'name', 'company', 'email', 'country', 'product', 'volume']);

        $response = $this->post('/partner', [
            'partner_type' => 'overseas-importer',
            'name' => 'Daniel Carter',
            'company' => 'Pacific Seafood Imports LLC',
            'email' => 'daniel@pacificseafood.example',
            'country' => 'United States',
            'product' => 'Tuna Saku, Steak & Poke',
            'volume' => '1-3 Containers / Quarter',
            'notes' => 'Looking for 40ft container quote.',
        ]);

        $response->assertRedirect('/partner')
            ->assertSessionHas('inquiry_receipt')
            ->assertSessionHas('toast');

        $receipt = session('inquiry_receipt');
        $this->assertStringStartsWith('UL-', $receipt['ref_id']);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Partnership Inquiry Received')
            ->assertSee('UL-')
            ->assertSee('Daniel Carter')
            ->assertSee('Pacific Seafood Imports LLC');
    }
}
