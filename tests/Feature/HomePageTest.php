<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_renders_content_from_configuration_and_keeps_report_links(): void
    {
        config([
            'wbs.org' => 'Satuan Uji',
            'wbs.homepage.title' => 'Judul Beranda Uji',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertViewIs('public.home')
            ->assertSee('Satuan Uji')
            ->assertSee('Judul Beranda Uji')
            ->assertSee('<title>Beranda · ngadubose</title>', false)
            ->assertSee(route('laporan.form'));
    }
}
