<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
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
        $response->assertHeader('Content-Security-Policy');
        $response->assertSee('<html lang="fr">', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('og:title', false);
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
        $this->get('/projects/auto-recap')
            ->assertStatus(200)
            ->assertSee('Auto-Recap')
            ->assertSee('Python')
            ->assertDontSee('Architecture &amp; Flux de Traitement', false);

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
        $response->assertSee('/projects/auto-recap', false);
    }

    public function test_contact_endpoint_validates_and_dispatches_mail(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact', [
            'name' => 'Moussa Ouédraogo',
            'email' => 'moussa@example.com',
            'subject' => 'Proposition de projet',
            'message' => 'Bonjour Adama, nous souhaitons collaborer sur une API Laravel.',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);

        Mail::assertSent(ContactMail::class, function (ContactMail $mail): bool {
            return $mail->payload['email'] === 'moussa@example.com'
                && $mail->payload['name'] === 'Moussa Ouédraogo';
        });
    }

    public function test_contact_endpoint_rejects_invalid_payload(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact', [
            'name' => 'A',
            'email' => 'not-an-email',
            'subject' => 'Sujet arbitraire',
            'message' => 'Court',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_endpoint_silently_ignores_honeypot(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact', [
            'name' => 'Bot Spam',
            'email' => 'bot@example.com',
            'subject' => 'Autre',
            'message' => 'Message automatisé envoyé par un robot.',
            'website' => 'https://spam.example.com',
        ]);

        $response->assertStatus(200);
        Mail::assertNothingSent();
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
