<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_page_displays_social_publisher_project(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Social Publisher (TikTok &amp; Facebook)', false);
        $response->assertSee('Python / FastAPI / Meta Graph API / TikTok API');
        $response->assertSeeInOrder(['Social Publisher (TikTok &amp; Facebook)', 'Auto-Recap'], false);
    }

    public function test_home_page_displays_auto_recap_project(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Auto-Recap');
        $response->assertSee('Python / Gemini / Whisper / FFmpeg');
        $response->assertSee('IA & Pipeline Vidéo');
    }

    public function test_home_page_displays_apk_list_project(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('APK List');
        $response->assertSee('Flutter / Android Natif / PostgreSQL');
        $response->assertSeeInOrder(['Urgence Médicale (Backend API)', 'APK List']);
        $response->assertDontSee('SCOOPS FAB');
    }

    public function test_home_page_displays_core_stack_fastapi(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('FastAPI');
    }

    public function test_home_page_sets_security_headers_and_seo_meta(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString('https://formsubmit.co', $csp);
        $response->assertSee('<html lang="fr">', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('og:title', false);
        $response->assertSee('https://formsubmit.co/ajax/', false);
    }

    public function test_language_switch_updates_locale_and_ignores_invalid_locale(): void
    {
        $this->from('/')->get('/lang/en')->assertRedirect('/');
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<html lang="en">', false)
            ->assertSee('Full-Stack Software Engineer');

        $this->from('/')->get('/lang/invalid')->assertRedirect('/');
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('<html lang="en">', false);
    }

    public function test_project_detail_page_renders_and_returns_404_for_unknown_project(): void
    {
        $this->get('/projects/social-publisher')
            ->assertStatus(200)
            ->assertSee('Social Publisher (TikTok &amp; Facebook)', false)
            ->assertSee('Auth X-API-Key')
            ->assertSee('Adapters TikTok / Meta')
            ->assertSee('https://github.com/adama-traore-github/publication_automatique', false);

        $this->get('/projects/auto-recap')
            ->assertStatus(200)
            ->assertSee('Auto-Recap')
            ->assertSee('Contexte & Problème')
            ->assertSee('Ma Contribution')
            ->assertSee('Capacités Clés')
            ->assertSee('Repo Privé')
            ->assertDontSee('Architecture &amp; Flux de Traitement', false);

        $this->get('/projects/safrimat-immo-mobile')
            ->assertStatus(200)
            ->assertSee('contribution ponctuelle au backend Supabase (hors déploiement)')
            ->assertDontSee('Déploiement en production sur Google Play Store');

        $this->get('/projects/urgence-medicale-backend')
            ->assertStatus(200)
            ->assertSee('API REST Express')
            ->assertSee('WebSockets Socket.IO');

        $this->get('/projects/scoops-fab')
            ->assertStatus(404);

        $this->get('/projects/projet-inexistant')
            ->assertStatus(404)
            ->assertSee('Page introuvable');
    }

    public function test_sitemap_xml_contains_home_and_projects(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('/projects/social-publisher', false);
        $response->assertSee('/projects/auto-recap', false);
    }

    public function test_translation_files_have_identical_keys(): void
    {
        $fr = json_decode((string) file_get_contents(lang_path('fr.json')), true, 512, JSON_THROW_ON_ERROR);
        $en = json_decode((string) file_get_contents(lang_path('en.json')), true, 512, JSON_THROW_ON_ERROR);

        $missingInEn = array_diff_key($fr, $en);
        $missingInFr = array_diff_key($en, $fr);

        $this->assertSame([], $missingInEn, 'Clés manquantes dans lang/en.json');
        $this->assertSame([], $missingInFr, 'Clés manquantes dans lang/fr.json');
    }
}
