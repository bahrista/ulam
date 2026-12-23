<?php

namespace Tests\Feature;

use App\Support\UlamContent;
use Tests\TestCase;

class PublicFrontendTest extends TestCase
{
    public function test_home_and_static_pages_render_successfully_without_business_line(): void
    {
        $homeResponse = $this->get('/')
            ->assertOk()
            ->assertSee('PROTEIN PERAIRAN NUSANTARA')
            ->assertSee('/assets/images/Upload/hero-banner.jpg')
            ->assertSee('Isabella')
            ->assertSee('Frabelle')
            ->assertSee('Tuna Royale')
            ->assertSee('Alfamart')
            ->assertSee('Indomaret')
            ->assertSee('DAPUR ULAM')
            ->assertSee('Inspirasi Resep Praktis & Anti Gagal')
            ->assertSee('CERITA ULAMARA')
            ->assertSee('Kata mereka yang merasakan nikmatnya Protein dari Ulam')
            ->assertSee('KENAPA ULAM')
            ->assertSee('Sumber Protein Pilihan Ulamara')
            ->assertSee('KATALOG ULAM')
            ->assertSee('Beragam Pilihan Protein dari Ulam')
            ->assertSee('SALURAN DISTRIBUSI')
            ->assertSee('Dapatkan di Toko Favorit Ulamara')
            ->assertSee('KEPERCAYAAN')
            ->assertSee('Ulam dalam Angka')
            ->assertSee('SERTIFIKASI & KEANGGOTAAN')
            ->assertSee('Standar Mutu yang Diakui Nasional & Global')
            ->assertSee('KABAR & CERITA ULAM')
            ->assertSee('Edukasi Gizi, Kabar Produk & Aksi Jaga Biru')
            ->assertSee('@proteindariulam')
            ->assertSee('#ProteinPerairanNusantara')
            ->assertSee('ulam.co.id')
            ->assertSee('info@ulam.co.id')
            ->assertSee('/assets/images/Certifications/msc.png')
            ->assertSee('/assets/images/Certifications/proper.png')
            ->assertDontSee('/business-line');

        foreach (UlamContent::site()['offline_retail'] ?? [] as $retail) {
            $homeResponse->assertSee($retail['logo'])
                ->assertSee($retail['name']);
        }

        $this->get('/about')
            ->assertOk()
            ->assertSee('TENTANG ULAM')
            ->assertSee('Beragam Produk. Satu Identitas.')
            ->assertDontSee('/business-line');

        $this->get('/products')
            ->assertOk()
            ->assertSee('Protein Perairan Nusantara untuk Setiap Dapur')
            ->assertSee('id="catalog-filter-form"', false)
            ->assertSee('id="catalog-sort-select"', false)
            ->assertSee('name="categories[]"', false)
            ->assertSee('name="q"', false)
            ->assertSee('catalog-cover-square')
            ->assertSee('lg:grid-cols-4')
            ->assertDontSee('/business-line');

        $this->get('/products?category=canned-tuna')
            ->assertOk()
            ->assertSee('Tuna Royale')
            ->assertSee('Pantai Manado Food Service');

        $this->get('/products?category=demersal')
            ->assertOk()
            ->assertSee('Kakap Merah')
            ->assertSee('Kuwe')
            ->assertSee('Manyung')
            ->assertSee('Semar')
            ->assertSee('Como')
            ->assertDontSee('Isabella');

        $this->get('/products?category=frozen-seafood')
            ->assertOk()
            ->assertSee('Kakap Merah')
            ->assertSee('Layang')
            ->assertSee('Nila')
            ->assertSee('Cumi')
            ->assertSee('Udang Kupas');

        $this->get('/products?category=tilapia')
            ->assertOk()
            ->assertSee('Fillet Tilapia')
            ->assertSee('Nila');

        $this->get('/products?categories[]=demersal&categories[]=crabmeat')
            ->assertOk()
            ->assertSee('Kakap Merah')
            ->assertSee('Kuwe')
            ->assertSee('Daging Rajungan')
            ->assertDontSee('Isabella');

        $this->get('/products?q=kakap')
            ->assertOk()
            ->assertSee('Kakap Merah')
            ->assertDontSee('Isabella');

        $this->get('/products?category=demersal&sort=name-asc')
            ->assertOk()
            ->assertSeeInOrder(['Como', 'Kakap Merah', 'Kuwe', 'Manyung', 'Semar']);

        $this->get('/products?category=demersal&sort=name-desc')
            ->assertOk()
            ->assertSeeInOrder(['Semar', 'Manyung', 'Kuwe', 'Kakap Merah', 'Como']);

        $this->get('/products?sort=popular')
            ->assertOk()
            ->assertSeeInOrder(['Isabella', 'Layang']);

        $this->get('/products/kakap-merah')
            ->assertOk()
            ->assertSee('Kakap Merah')
            ->assertSee('Ikan Demersal')
            ->assertSee('Ikan &amp; Seafood Beku', false);

        $this->get('/products/kuwe')->assertOk()->assertSee('Kuwe');
        $this->get('/insight/sustainability')->assertOk()->assertSee('JAGA BIRU ULAM');
        $this->get('/insight/recipe')->assertOk()->assertSee('Nasi Goreng Tuna Ulam');
        $this->get('/insight/article')->assertOk()->assertSee('Beragam Produk, Satu Identitas');

        $this->get('/partner')
            ->assertOk()
            ->assertSee('Bermitra Langsung dengan Ulam')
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
                ->assertSee($recipe['title']['id']);
        }

        foreach (UlamContent::articles() as $article) {
            $this->get('/insight/article/'.$article['slug'])
                ->assertOk()
                ->assertSee($article['title']['id']);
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

        foreach (UlamContent::site()['offline_retail'] ?? [] as $retail) {
            $this->assertTrue(UlamContent::assetExists($retail['logo']), "Missing retail logo: {$retail['logo']}");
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
        $this->get('/')
            ->assertOk()
            ->assertSee('Protein Perairan Nusantara, Praktis di Dapur Ulamara.');

        $this->from('/')
            ->post('/locale/en')
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'en');

        $this->withSession(['locale' => 'en'])
            ->get('/')
            ->assertOk()
            ->assertSee('Indonesian Seafood Protein, Made Effortless for Ulamara.')
            ->assertSee('LEADERSHIP MESSAGE')
            ->assertSee('B2B Partnership');

        $this->withSession(['locale' => 'en'])
            ->get('/about')
            ->assertOk()
            ->assertSee('ABOUT ULAM');

        $this->from('/about')
            ->post('/locale/id')
            ->assertRedirect('/about')
            ->assertSessionHas('locale', 'id');
    }

    public function test_partner_form_supports_query_prefill_validation_and_submission(): void
    {
        $this->get('/partner?type=horeca&product=Fillet+Tilapia')
            ->assertOk()
            ->assertSee('value="horeca" class="sr-only partner-type-radio" checked', false)
            ->assertSee('value="Fillet Tilapia" selected', false);

        $this->from('/partner')
            ->post('/partner', [])
            ->assertRedirect('/partner')
            ->assertSessionHasErrors(['partner_type', 'name', 'company', 'email', 'country', 'product', 'volume']);

        $response = $this->post('/partner', [
            'partner_type' => 'horeca',
            'name' => 'Daniel Carter',
            'company' => 'Pacific Seafood Imports LLC',
            'email' => 'daniel@pacificseafood.example',
            'country' => 'Jakarta, Indonesia',
            'product' => 'Isabella',
            'volume' => 'Domestic Wholesale / HoReCa',
            'notes' => 'Butuh penawaran rutin bulanan.',
        ]);

        $response->assertRedirect('/partner')
            ->assertSessionHas('inquiry_receipt')
            ->assertSessionHas('toast');

        $receipt = session('inquiry_receipt');
        $this->assertStringStartsWith('UL-', $receipt['ref_id']);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Permintaan Kemitraan Diterima')
            ->assertSee('UL-')
            ->assertSee('Daniel Carter')
            ->assertSee('Pacific Seafood Imports LLC');
    }
}
