<?php

namespace Tests\Feature;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class PublicLegalPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_privacy_and_terms_are_public_without_an_account(): void
    {
        $this->get(route('privacy-policy'))->assertOk()->assertSee('Privacy Policy')
            ->assertSee('Essential cookies and browser storage');
        $this->get(route('terms-of-use'))->assertOk()->assertSee('Terms of Use');
        $this->assertGuest();
    }

    public function test_both_staff_roles_can_read_the_same_public_pages(): void
    {
        foreach (['responder', 'admin'] as $role){
            $this->actingAs(User::make(['role' => $role]));
            $this->get(route('privacy-policy'))->assertOk();
            $this->get(route('terms-of-use'))->assertOk();
        }
    }

    public function test_landing_footer_and_report_form_link_to_both_pages_without_required_agreement(): void
    {
        $response = $this->get('/')->assertOk();
        $response->assertSeeInOrder(['id="incident-privacy-notice"', 'id="submitBtn"'], false);

        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xpath = new DOMXPath($document);

        foreach (['privacy-policy', 'terms-of-use'] as $page){
            $url = route($page);
            $this->assertSame(1, $xpath->query('//footer//a[@href="' . $url . '"]')->length);
            $this->assertSame(1, $xpath->query('//form[@id="incident-report-form"]//a[@href="' . $url . '"]')->length);
        }

        $this->assertSame(0, $xpath->query('//form[@id="incident-report-form"]//input[@type="checkbox" and @required]')->length);
    }

    public function test_shared_responder_and_admin_login_has_public_legal_links(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('responder or admin account')
            ->assertSee('href="' . route('privacy-policy') . '"', false)
            ->assertSee('href="' . route('terms-of-use') . '"', false);
    }
}
