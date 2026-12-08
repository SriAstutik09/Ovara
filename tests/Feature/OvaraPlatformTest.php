<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OvaraPlatformTest extends TestCase
{
    public function test_home_page_renders_live_schema_and_contains_no_museum_branding(): void
    {
        // Without Accept-Language header, default locale MUST be Indonesian ('id')
        $response = $this->withHeaders(['Accept-Language' => ''])->get('/');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('<html lang="id"', $html);
        $this->assertStringContainsString('Ovara', $html);
        $this->assertStringContainsString('Stacking (Top-3 + LogReg)', $html);
        $this->assertStringContainsString('96.57%', $html);
        $this->assertStringContainsString('Sri Astutik N.A', $html);
        $this->assertStringNotContainsStringIgnoringCase('museum', $html);

        // Forbidden lab features must never appear in form markup
        foreach ([
            'LH_hormone',
            'FSH_hormone',
            'TSH_hormone',
            'Prolactin_hormone',
            'Hemoglobin_level',
            'Diabetes_measurment',
            'Cyst_ovary',
            'Hormonal_imbalance',
            'Family_background',
        ] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }
    }

    public function test_locale_switching_changes_html_lang_and_translations(): void
    {
        // Test GET /locale/en link used in header navigation
        $getSwitch = $this->from('/')->get('/locale/en');
        $getSwitch->assertRedirect('/');
        $getSwitch->assertCookie('ovara_locale', 'en');

        $enPage = $this->withCookie('ovara_locale', 'en')->get('/');
        $enPage->assertStatus(200);
        $enHtml = $enPage->getContent();
        $this->assertStringContainsString('<html lang="en"', $enHtml);
        $this->assertStringContainsString('Understand PCOS', $enHtml);
        $this->assertStringContainsString('Rotterdam Criteria', $enHtml);
        $this->assertStringContainsString('Normal Ovary vs Polycystic Ovary (PCOS)', $enHtml);

        // Test switching back to Indonesian via GET /locale/id
        $idSwitch = $this->from('/')->get('/locale/id');
        $idSwitch->assertRedirect('/');
        $idSwitch->assertCookie('ovara_locale', 'id');

        // Also keep POST /locale JSON support verified
        $this->postJson('/locale', ['locale' => 'en'])
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'locale' => 'en']);
    }

    public function test_methodology_page_and_notebook_download_exist(): void
    {
        $response = $this->get('/metodologi');
        $response->assertStatus(200);
        $response->assertSee('Stacking (Top-3 + LogReg)');
        $response->assertSee('E_MI_Top12');
        $response->assertSee('Prediksi_PCOS_Final.ipynb');

        $this->assertFileExists(public_path('downloads/Prediksi_PCOS_Final.ipynb'));
    }

    public function test_live_predictions_cover_low_uncertain_and_high_risk_zones(): void
    {
        // 1. Low risk sample
        $lowPayload = [
            'Weight_kg' => 52,
            'Height_m' => 1.60,
            'Diagnosis_age' => 'Young adult',
            'Period_type' => 'Regular',
            'Excess_facial_hair' => 'No',
            'Excess_body_hair' => 'No',
            'Gain_weight' => 'No',
            'Dark_area' => 'No',
            'Hormonal_acne_face' => 'No',
            'Insomnia' => 'No',
            'Losing_hair' => 'No',
            'Slow_activity' => 'No',
            'Pimple_face' => 'No',
        ];

        $lowRes = $this->postJson('/predict', $lowPayload);
        $lowRes->assertStatus(200)->assertJson(['zone' => 'low']);
        $this->assertLessThanOrEqual(0.42, $lowRes->json('probability'));

        // 2. Uncertain zone sample (0.42 < p < 0.78)
        $uncertainPayload = array_merge($lowPayload, [
            'Weight_kg' => 48,
            'Height_m' => 1.62,
            'Period_type' => 'Irregular',
        ]);

        $uncertainRes = $this->postJson('/predict', $uncertainPayload);
        $uncertainRes->assertStatus(200)->assertJson(['zone' => 'uncertain']);
        $this->assertGreaterThan(0.42, $uncertainRes->json('probability'));
        $this->assertLessThan(0.78, $uncertainRes->json('probability'));

        // 3. High risk sample (p >= 0.78)
        $highPayload = [
            'Weight_kg' => 74,
            'Height_m' => 1.56,
            'Diagnosis_age' => 'Young adult',
            'Period_type' => 'Irregular',
            'Excess_facial_hair' => 'Yes',
            'Excess_body_hair' => 'Yes',
            'Gain_weight' => 'Yes',
            'Dark_area' => 'Yes',
            'Hormonal_acne_face' => 'Yes',
            'Insomnia' => 'Yes',
            'Losing_hair' => 'Yes',
            'Slow_activity' => 'Yes',
            'Pimple_face' => 'Yes',
        ];

        $highRes = $this->postJson('/predict', $highPayload);
        $highRes->assertStatus(200)->assertJson(['zone' => 'high']);
        $this->assertGreaterThanOrEqual(0.78, $highRes->json('probability'));
    }

    public function test_predict_endpoint_rejects_invalid_inputs_with_422(): void
    {
        $invalidPayload = [
            'Weight_kg' => 12,
            'Height_m' => 1.60,
            'Diagnosis_age' => 'Young adult',
            'Period_type' => 'InvalidChoice',
        ];

        $this->postJson('/predict', $invalidPayload)
            ->assertStatus(422);
    }

    public function test_chat_endpoint_sanitizes_output_and_keeps_api_key_server_side(): void
    {
        Config::set('services.gemini.api_key', 'TEST_SERVER_ONLY_SECRET_KEY_999');

        $homeHtml = $this->get('/')->getContent();
        $this->assertStringNotContainsString('TEST_SERVER_ONLY_SECRET_KEY_999', $homeHtml);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => "<script>alert(1)</script>PCOS dapat dikelola dengan pola hidup sehat dan konsultasi dokter."],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $chatRes = $this->postJson('/api/chat', [
            'message' => 'Apa arti zona risiko saya?',
            'context' => [
                'zone' => 'uncertain',
                'probability' => 0.485,
            ],
        ]);

        $chatRes->assertStatus(200);
        $reply = $chatRes->json('reply');
        $this->assertStringNotContainsString('<script>', $reply);
        $this->assertStringContainsString('PCOS dapat dikelola', $reply);

        $this->deleteJson('/api/chat')
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'history' => []]);
    }
}
