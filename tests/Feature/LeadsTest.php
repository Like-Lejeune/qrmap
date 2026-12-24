<?php

use App\Models\ContactRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function staff(string $role): User { $u = User::factory()->create(); $u->forceFill(["role" => $role])->save(); return $u; }
function lead(array $a = []): ContactRequest { return ContactRequest::create($a + ['subject' => 'demo', 'name' => 'Awa Ngo', 'phone' => '699 11 22 33']); }

it('montre une demande envoyée depuis le site', function () {
    Mail::fake();
    $this->post('/contact', ['subject' => 'diagnostic', 'name' => 'Dr Mbarga', 'organization' => 'Clinique Test', 'phone' => '+237 677 00 00 00',
        'email' => 'mbarga@exemple.cm', 'message' => 'Trois étages', 'consent' => '1', 'simulation' => json_encode(['floors' => 3, 'rooms' => 40, 'sign' => true, 'x' => ['y']])])->assertSessionHasNoErrors();
    $this->actingAs(staff('commercial'));
    $this->get('/admin/demandes')->assertOk()->assertSee('Dr Mbarga')->assertSee('Trois étages');
    $this->get(route('admin.leads.show', ContactRequest::first()))->assertOk()->assertSee('Clinique Test')->assertSee('wa.me/237677000000', false)->assertSee('Étages');
});

it('est réservée aux commerciaux et super administrateurs', function () {
    $lead = lead();
    $urls = [['get', '/admin/demandes'], ['get', '/admin/demandes/export'], ['get', route('admin.leads.show', $lead)], ['put', route('admin.leads.update', $lead)], ['delete', route('admin.leads.destroy', $lead)]];
    foreach ($urls as [$v, $u]) $this->json($v, $u)->assertUnauthorized();
    $this->actingAs(staff('user'));
    foreach ($urls as [$v, $u]) $this->json($v, $u)->assertForbidden();
    $this->get('/dashboard')->assertDontSee('/admin/demandes');
    $this->actingAs(staff('super_admin'))->get('/dashboard')->assertSee('/admin/demandes');
    $this->actingAs(staff('commercial'))->get('/admin/demandes')->assertOk();
    $this->get('/admin/blog')->assertForbidden();
    $this->get('/admin/demandes/' . $lead->id)->assertNotFound();
});

it('suit une demande : note, état, relance', function () {
    $me = staff('commercial'); $this->actingAs($me);
    $lead = lead(); $url = route('admin.leads.update', $lead);
    $today = now(config('qrmap.timezone'))->toDateString();

    $this->put($url, ['status' => 'contacted', 'body' => 'Rappelée', 'follow_up_on' => $today])->assertRedirect();
    $this->get('/admin/demandes?etat=relancer')->assertSee('Awa Ngo')->assertSee('À relancer (1)');
    $this->get(route('admin.leads.show', $lead))->assertSee('Rappelée')->assertSee($me->name);
    $this->put($url, ['status' => 'contacted', 'follow_up_on' => now()->addDays(3)->toDateString()]);
    $this->get('/admin/demandes?etat=relancer')->assertDontSee('Awa Ngo');
    expect($lead->notes()->count())->toBe(1);                 // rien à noter : pas de ligne vide
    $this->put($url, ['status' => 'won', 'follow_up_on' => $today]);
    expect($lead->fresh()->follow_up_on)->toBeNull()->and($lead->notes()->count())->toBe(2);
    $this->put($url, ['status' => 'pirate'])->assertSessionHasErrors('status');

    $this->delete(route('admin.leads.destroy', $lead))->assertRedirect('/admin/demandes');
    expect(ContactRequest::count())->toBe(0)->and(\App\Models\ContactRequestNote::count())->toBe(0);
});

it('filtre, cherche et exporte sans formule Excel', function () {
    $this->actingAs(staff('commercial'));
    lead(['message' => '=HYPERLINK("http://pirate")', 'phone' => '+237 699112233']);
    lead(['name' => 'Paul 100%', 'status' => 'lost']);
    $this->get('/admin/demandes?q=100%25')->assertSee('Paul 100%')->assertDontSee('Awa Ngo');
    $this->get('/admin/demandes?etat=lost')->assertSee('Paul')->assertDontSee('Awa Ngo');
    $this->get('/admin/demandes?q[]=x&etat[]=y')->assertOk();
    $csv = $this->get('/admin/demandes/export?etat=new')->assertOk()->streamedContent();
    expect($csv)->toContain("'=HYPERLINK")->toContain('+237 699112233')->not->toContain("'+237")->not->toContain('Paul');
});

it('affiche sans danger un message malveillant', function () {
    $lead = lead(['name' => '<script>alert(1)</script>', 'message' => '<img src=x onerror=alert(2)>', 'simulation' => ['type' => '<b>x</b>']]);
    $this->actingAs(staff('commercial'));
    foreach (['/admin/demandes', route('admin.leads.show', $lead)] as $u) {
        $this->get($u)->assertOk()->assertDontSee('<script>alert(1)', false)->assertDontSee('<img src=x', false)->assertDontSee('<b>x</b>', false);
    }
});

it('prépare le bon numéro WhatsApp', function (string $phone, ?string $expected) {
    expect(lead(['phone' => $phone])->whatsapp_number)->toBe($expected);
})->with([['699 11 22 33', '237699112233'], ['+237 699-11-22-33', '237699112233'], ['00237699112233', '237699112233'], ['237699112233', '237699112233'], ['+33 6 12 34 56 78', '33612345678'], ['abc', null], ['1234', null]]);

it('donne et retire l\'accès commercial', function () {
    $u = User::factory()->create(['email' => 'parfait@exemple.cm']); $admin = staff('super_admin');
    $this->artisan('qrmap:commercial', ['email' => 'Parfait@exemple.cm'])->assertSuccessful();
    expect($u->fresh()->canSeeLeads())->toBeTrue()->and($u->fresh()->isSuperAdmin())->toBeFalse();
    $this->artisan('qrmap:commercial', ['email' => 'parfait@exemple.cm', '--retirer' => true]);
    expect($u->fresh()->canSeeLeads())->toBeFalse();
    $this->artisan('qrmap:commercial', ['email' => $admin->email, '--retirer' => true]);
    expect($admin->fresh()->isSuperAdmin())->toBeTrue();
});
