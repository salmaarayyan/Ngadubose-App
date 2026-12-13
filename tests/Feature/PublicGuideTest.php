<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicGuideTest extends TestCase
{
    public function test_public_guide_renders_in_navigation_and_links_to_report_and_tracking(): void
    {
        $this->get(route('panduan'))
            ->assertOk()
            ->assertViewIs('public.panduan')
            ->assertSee('Panduan penggunaan')
            ->assertSee('Pertanyaan yang sering diajukan')
            ->assertSee('Apakah saya harus membuat akun untuk melapor?')
            ->assertSee('Bagaimana cara melacak laporan saya?')
            ->assertSee('href="'.route('panduan').'"', false)
            ->assertSee('href="'.route('laporan.form').'"', false)
            ->assertSee('href="'.route('lacak.status').'"', false);
    }
}
