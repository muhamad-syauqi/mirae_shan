<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_public_pages_render(): void
    {
        foreach (['/', '/template', '/harga', '/tentang', '/login', '/daftar', '/template/luxury'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_catalog_filters_by_category_and_search(): void
    {
        $this->get('/template?kategori=floral')->assertOk()->assertSee('/template/blue-floral', false)->assertSee('/template/floral', false)->assertDontSee('/template/bohemian', false);
        $this->get('/template?q=Rustic')->assertOk()->assertSee('/template/rustic', false)->assertDontSee('/template/minimalist', false);
    }

    public function test_inactive_template_hidden(): void
    {
        \App\Models\Template::where('slug', 'rustic')->update(['is_active' => false]);
        $this->get('/template/rustic')->assertNotFound();
        $this->get('/template')->assertDontSee('/template/rustic', false);
    }
}
