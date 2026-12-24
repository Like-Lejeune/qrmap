<?php

use App\Mail\ResetPasswordMail;
use App\Models\Site;
use App\Models\User;
use App\Support\SvgImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();
    $this->user = User::factory()->create(['email' => 'client@exemple.cm', 'password' => Hash::make('ancien-mdp1')]);
});

function resetMail(): ResetPasswordMail { return Mail::sent(ResetPasswordMail::class)->last(); }
function newPassword(string $token, string $pw = 'nouveau-mdp1', string $email = 'client@exemple.cm') {
    return test()->post('/nouveau-mot-de-passe', ['token' => $token, 'email' => $email, 'password' => $pw, 'password_confirmation' => $pw]);
}

it('change le mot de passe avec le lien reçu, une seule fois', function () {
    $this->get('/login')->assertSee('/mot-de-passe-oublie');
    $this->get('/mot-de-passe-oublie')->assertOk();
    $this->post('/mot-de-passe-oublie', ['email' => 'client@exemple.cm'])->assertSessionHas('status');
    Mail::assertSent(ResetPasswordMail::class, fn ($m) => $m->hasTo('client@exemple.cm') && $m->hasFrom('noreply@qrmap.app'));
    $token = resetMail()->token;

    $this->get("/nouveau-mot-de-passe/$token?email=client@exemple.cm")->assertOk()->assertHeader('Referrer-Policy', 'no-referrer')->assertSee($token);
    newPassword($token, 'court')->assertSessionHasErrors('password');
    newPassword('faux')->assertSessionHasErrors('email');
    newPassword($token)->assertRedirect('/login')->assertSessionHas('status');
    newPassword($token, 'encore-un-1')->assertSessionHasErrors('email');

    $this->post('/login', ['email' => 'client@exemple.cm', 'password' => 'ancien-mdp1'])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => 'client@exemple.cm', 'password' => 'nouveau-mdp1'])->assertRedirect('/dashboard');
});

it('ne révèle pas si une adresse a un compte', function () {
    $a = $this->post('/mot-de-passe-oublie', ['email' => 'client@exemple.cm'])->assertSessionHasNoErrors();
    $sa = session('status');
    $this->post('/mot-de-passe-oublie', ['email' => 'inconnu@exemple.cm'])->assertSessionHasNoErrors()->assertStatus($a->status());
    expect(session('status'))->toBe($sa);
    Mail::assertSentCount(1);
    newPassword('faux', email: 'inconnu@exemple.cm')->assertSessionHasErrors('email');
});

it('refuse un lien de plus de 60 minutes et n\'envoie qu\'un e-mail par minute', function () {
    $this->post('/mot-de-passe-oublie', ['email' => 'client@exemple.cm']);
    $this->post('/mot-de-passe-oublie', ['email' => 'client@exemple.cm']);
    Mail::assertSentCount(1);
    $this->travel(61)->minutes();
    newPassword(resetMail()->token)->assertSessionHasErrors('email');
});

it('envoie le lien vers le site officiel même si la requête annonce un autre domaine', function () {
    config(['app.url' => 'https://qrmap.app']);
    $this->call('POST', 'http://pirate.example/mot-de-passe-oublie', ['email' => 'client@exemple.cm']);
    $html = resetMail()->render();
    expect($html)->toContain('https://qrmap.app/nouveau-mot-de-passe/')->not->toContain('pirate.example/nouveau');
});

it('écrit l\'e-mail et les pages en anglais', function () {
    $this->user->update(['locale' => 'en']);
    $html = (new ResetPasswordMail($this->user, 'abc'))->locale('en')->render();
    expect($html)->toContain('Choose a new password')->not->toContain('mot de passe</a>')->not->toContain('Vous');
    $this->get('/langue/en');
    $this->get('/mot-de-passe-oublie')->assertSee('Send me the link')->assertDontSee('Recevoir');
    $this->get('/nouveau-mot-de-passe/x?email=a@b.cm')->assertSee('Save password')->assertDontSee('Enregistrer');
});

it('déconnecte les autres appareils après le changement', function () {
    $this->post('/login', ['email' => 'client@exemple.cm', 'password' => 'ancien-mdp1']);
    $this->get('/dashboard')->assertOk();
    $this->user->fresh()->forceFill(['password' => 'autre-mdp-1'])->save();   // changé depuis un autre appareil
    auth()->forgetGuards();
    $this->get('/dashboard')->assertRedirect('/login');
});

it('confirme l\'adresse d\'un compte pas encore activé', function () {
    $this->user->forceFill(['activation_required' => true, 'email_verified_at' => null])->save();
    $this->post('/mot-de-passe-oublie', ['email' => 'client@exemple.cm']);
    newPassword(resetMail()->token)->assertRedirect('/login');
    expect($this->user->fresh()->email_verified_at)->not->toBeNull();
});

it('bloque la connexion après 5 erreurs, puis la rouvre', function () {
    $try = fn (string $pw, string $email = 'client@exemple.cm') => $this->post('/login', ['email' => $email, 'password' => $pw]);
    foreach (range(1, 5) as $i) $try("faux$i");
    $try('ancien-mdp1');                                   // bon mot de passe, mais bloqué
    expect(auth()->check())->toBeFalse()->and(session('errors')->first('email'))->toContain('5 minutes');
    $try('ancien-mdp1', 'CLIENT@exemple.cm');              // majuscules : même compteur
    expect(auth()->check())->toBeFalse();
    // Le formulaire d'inscription ne contourne pas la limite
    $this->post('/register', ['first_name' => 'A', 'last_name' => 'B', 'email' => 'client@exemple.cm', 'password' => 'ancien-mdp1', 'password_confirmation' => 'ancien-mdp1']);
    expect(auth()->check())->toBeFalse();
    // Les autres clients ne sont pas touchés
    User::factory()->create(['email' => 'autre@exemple.cm', 'password' => Hash::make('mdp-autre-1')]);
    $try('mdp-autre-1', 'autre@exemple.cm');
    expect(auth()->check())->toBeTrue();
    $this->post('/logout');

    $this->travel(6)->minutes();
    $try('ancien-mdp1')->assertRedirect('/dashboard');
});

it('débloque la connexion quand le mot de passe est changé', function () {
    foreach (range(1, 6) as $i) $this->post('/login', ['email' => 'client@exemple.cm', 'password' => "faux$i"]);
    $this->post('/mot-de-passe-oublie', ['email' => 'client@exemple.cm']);
    newPassword(resetMail()->token);
    $this->post('/login', ['email' => 'client@exemple.cm', 'password' => 'nouveau-mdp1'])->assertRedirect('/dashboard');
});

it('affiche un plan SVG comme image, sans exécuter son contenu', function () {
    $svg = '<svg viewBox="0 0 10 10"><script>alert(1)</script><rect width="10" height="10"/></svg>';
    $site = Site::create(['user_id' => $this->user->id, 'name' => 'S']);
    $b = $site->buildings()->create(['name' => 'B', 'floors_count' => 1]);
    $b->floors()->create(['level' => 0, 'label' => 'RDC', 'rooms' => [], 'plan_2d' => ['type' => 'svg', 'svg' => $svg]]);
    $this->actingAs($this->user)->get(route('buildings.show', $b))->assertOk()
        ->assertDontSee('<script>alert(1)', false)->assertSee(SvgImage::src($svg), false)->assertDontSee('href="#" class="nav-link', false);
    expect(base64_decode(explode(',', SvgImage::src($svg))[1]))->toStartWith('<svg xmlns="http://www.w3.org/2000/svg" viewBox');
});
