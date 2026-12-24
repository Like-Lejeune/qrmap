<?php

use App\Mail\WelcomeActivationMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function signup(array $more = []) {
    return test()->post('/register', $more + [
        'first_name' => 'Awa', 'last_name' => 'Ngo', 'email' => 'awa@exemple.cm',
        'password' => 'motdepasse1', 'password_confirmation' => 'motdepasse1',
    ]);
}
function lastCode(): string {
    return Mail::sent(WelcomeActivationMail::class)->last()->code;
}

beforeEach(fn () => Mail::fake());

it('envoie le code depuis noreply et bloque l\'accès avant activation', function () {
    signup()->assertRedirect('/activation');
    Mail::assertSent(WelcomeActivationMail::class, fn ($m) => $m->hasTo('awa@exemple.cm') && $m->hasFrom('noreply@qrmap.app'));
    $this->get('/dashboard')->assertRedirect('/activation');
    $this->getJson('/dashboard')->assertStatus(403);
    $this->get('/activation')->assertOk()->assertSee('awa@exemple.cm');
    expect(User::first()->activation_code)->not->toBe(lastCode());
});

it('confirme l\'adresse en base avec le bon code', function () {
    signup();
    $this->post('/activation', ['code' => substr(lastCode(), 0, 3) . ' ' . substr(lastCode(), 3)])->assertRedirect('/dashboard');
    expect(User::first()->email_verified_at)->not->toBeNull();
    $this->get('/dashboard')->assertOk();
});

it('bloque le code après 5 erreurs ou 30 minutes', function () {
    signup();
    $bad = lastCode() === '000000' ? '111111' : '000000';
    foreach (range(1, 5) as $i) $this->post('/activation', ['code' => $bad])->assertSessionHasErrors('code');
    $this->post('/activation', ['code' => lastCode()])->assertSessionHasErrors('code');
    expect(User::first()->email_verified_at)->toBeNull();

    $this->travel(2)->minutes();
    $this->post('/activation/renvoyer')->assertSessionHas('status');
    $this->travel(31)->minutes();
    $this->post('/activation', ['code' => lastCode()])->assertSessionHasErrors('code');
    expect(User::first()->email_verified_at)->toBeNull();
});

it('n\'envoie qu\'un e-mail par minute', function () {
    signup();
    $this->post('/activation/renvoyer');
    Mail::assertSentCount(1);
    $this->travel(61)->seconds();
    $this->post('/activation/renvoyer');
    Mail::assertSentCount(2);
});

it('accepte un formulaire d\'inscription envoyé deux fois', function () {
    signup();
    auth()->logout();
    signup()->assertRedirect('/activation');
    expect(User::count())->toBe(1);
    Mail::assertSentCount(1);
});

it('refuse une adresse déjà prise avec un autre mot de passe', function () {
    signup();
    auth()->logout();
    signup(['password' => 'autrechose9', 'password_confirmation' => 'autrechose9'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('corrige une adresse mal saisie et annule l\'ancien code', function () {
    signup();
    $old = lastCode();
    $this->travel(61)->seconds();
    $this->post('/activation/adresse', ['email' => 'awa.ngo@exemple.cm'])->assertRedirect('/activation');
    Mail::assertSent(WelcomeActivationMail::class, fn ($m) => $m->hasTo('awa.ngo@exemple.cm'));
    if ($old !== lastCode()) $this->post('/activation', ['code' => $old])->assertSessionHasErrors('code');
    $this->post('/activation', ['code' => lastCode()])->assertRedirect('/dashboard');
});

it('renvoie un code à la connexion si le compte n\'est pas activé', function () {
    signup();
    auth()->logout();
    $this->travel(40)->minutes();
    $this->post('/login', ['email' => 'awa@exemple.cm', 'password' => 'motdepasse1'])->assertRedirect('/activation');
    Mail::assertSentCount(2);
});

it('ne bloque pas les comptes déjà existants', function () {
    User::create(['name' => 'Ancien', 'email' => 'ancien@exemple.cm', 'password' => 'motdepasse1']);
    $this->post('/login', ['email' => 'ancien@exemple.cm', 'password' => 'motdepasse1'])->assertRedirect('/dashboard');
    $this->get('/dashboard')->assertOk();
    Mail::assertNothingSent();
});

it('garde le compte si l\'e-mail ne part pas', function () {
    Mail::shouldReceive('to->locale->send')->andThrow(new RuntimeException('SMTP'));
    signup()->assertRedirect('/activation')->assertSessionHasErrors('code');
    expect(User::first()->activation_sent_at)->toBeNull();
});

it('ouvre l\'éditeur au lieu de planter sur « Générer un QR code »', function () {
    $this->actingAs(User::create(['name' => 'A', 'email' => 'a@exemple.cm', 'password' => 'motdepasse1']));
    $this->get('/qrcodes/create')->assertRedirect('/plan-editor');
});
