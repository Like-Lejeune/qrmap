{{-- resources/views/contact.blade.php --}}
@extends('layouts.site')
@php
  $seoGraph = [\App\Support\Seo::breadcrumb([['Contact', '/contact']])];
@endphp

@section('title', "Contact : demander une démo ou un devis | QRMap")
@section('description', "Demandez une démo de QRMap, un diagnostic de votre bâtiment ou un devis de signalétique. Par formulaire, e-mail ou WhatsApp, depuis Yaoundé.")


@push('styles')
<style>
  .f-label{display:block;font-size:14px;font-weight:600;color:#10141b;margin-bottom:8px}
  .f-input{width:100%;padding:14px 16px;border-radius:12px;border:1px solid #cfd6cc;background:#fff;color:#10141b;font:inherit;font-size:16px}
  .f-input:focus{outline:none;border-color:#0f7a3a;box-shadow:0 0 0 3px rgba(15,122,58,.15)}
  .f-error{margin:6px 0 0;font-size:14px;color:#b42318}
  .f-hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
</style>
@endpush

@section('content')
@include('partials.page-hero', ['kicker' => 'Contact', 'title' => 'Parlons de votre bâtiment.', 'lead' => "Une démo, un diagnostic, un devis de signalétique ou une simple question : écrivez-nous, nous revenons vers vous rapidement.", 'width' => '1240px'])

<section style="background: #f4f6f3; color: #10141b">
  <div style="max-width: 1240px; margin: 0 auto; padding: 56px 32px 110px; display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start">

    <div style="flex: 999 1 560px; min-width: 0; padding: 36px; border-radius: 28px; background: #ffffff; border: 1px solid #e1e6df">
      @if (session('sent'))
        <div role="status" style="padding: 28px; border-radius: 20px; background: #eafbf2; border: 1px solid #b7ebcf">
          <p style="margin: 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 26px; color: #0f7a3a">Merci, votre demande est bien arrivée.</p>
          <p style="margin: 10px 0 0; font-size: 17px; line-height: 1.6; color: #3a4250">Nous vous recontactons au numéro ou à l'adresse indiqués. Si c'est urgent, écrivez-nous directement sur WhatsApp.</p>
          <p style="margin: 18px 0 0"><a href="/" style="color: #0f7a3a; font-weight: 600">← Retour à l'accueil</a></p>
        </div>
      @else
        <form method="POST" action="{{ route('contact.store') }}" novalidate style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 22px">
          @csrf
          <div class="f-hp" aria-hidden="true"><label for="website">Ne pas remplir</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
          <input type="hidden" name="simulation" value="{{ old('simulation', $simulation) }}">

          <div style="grid-column: 1 / -1">
            <label class="f-label" for="subject">Votre demande</label>
            <select class="f-input" id="subject" name="subject">
              @foreach ($subjects as $key => $label)
                <option value="{{ $key }}" @selected(old('subject', $subject) === $key)>{{ $label }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="f-label" for="name">Nom complet *</label>
            <input class="f-input" id="name" name="name" required autocomplete="name" value="{{ old('name') }}">
            @error('name')<p class="f-error">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="f-label" for="organization">Établissement ou organisation</label>
            <input class="f-input" id="organization" name="organization" autocomplete="organization" value="{{ old('organization') }}">
          </div>
          <div>
            <label class="f-label" for="phone">Téléphone / WhatsApp *</label>
            <input class="f-input" id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="+237 …" value="{{ old('phone') }}">
            @error('phone')<p class="f-error">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="f-label" for="email">E-mail</label>
            <input class="f-input" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}">
            @error('email')<p class="f-error">{{ $message }}</p>@enderror
          </div>
          <div style="grid-column: 1 / -1">
            <label class="f-label" for="building_type">Type de bâtiment</label>
            <select class="f-input" id="building_type" name="building_type">
              <option value="">—</option>
              @foreach ($buildingTypes as $type)
                <option value="{{ $type }}" @selected(old('building_type') === $type)>{{ $type }}</option>
              @endforeach
            </select>
          </div>
          <div style="grid-column: 1 / -1">
            <label class="f-label" for="message">Message</label>
            <textarea class="f-input" id="message" name="message" rows="6" placeholder="Nombre d'étages, de services, vos délais…">{{ old('message', $prefill) }}</textarea>
          </div>
          <div style="grid-column: 1 / -1">
            <label style="display: flex; gap: 12px; align-items: flex-start; font-size: 15px; line-height: 1.5; color: #3a4250; cursor: pointer">
              <input type="checkbox" name="consent" value="1" @checked(old('consent')) style="width: 20px; height: 20px; margin: 2px 0 0; accent-color: #0f7a3a; flex: none">
              <span>J'accepte que QRMap utilise ces informations pour me recontacter. Voir la <a href="/confidentialite" style="color: #0f7a3a">politique de confidentialité</a>.</span>
            </label>
            @error('consent')<p class="f-error">{{ $message }}</p>@enderror
          </div>
          <div style="grid-column: 1 / -1">
            <button type="submit" style="width: 100%; padding: 18px 28px; border: 0; border-radius: 999px; background: #0b0d12; color: #4fffb0; font: inherit; font-weight: 700; font-size: 17px; cursor: pointer">Envoyer ma demande</button>
          </div>
        </form>
      @endif
    </div>

    <aside style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 16px">
      <a href="https://wa.me/237695249549" style="display: block; padding: 26px; border-radius: 24px; background: #0b0d12; color: #eef1f5">
        <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4fffb0">Le plus rapide</p>
        <p style="margin: 8px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">WhatsApp</p>
        <p style="margin: 4px 0 0; font-size: 17px; color: #b4bcc9">+237 695 249 549</p>
      </a>
      <a href="mailto:contact@qrmap.app" style="display: block; padding: 26px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df; color: #10141b">
        <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4a5260">E-mail</p>
        <p style="margin: 8px 0 0; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 22px">contact@qrmap.app</p>
      </a>
      <div style="padding: 26px; border-radius: 24px; background: #ffffff; border: 1px solid #e1e6df">
        <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #4a5260">Avant de nous écrire</p>
        <p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #3a4250">Essayez la <a href="/demo" style="color: #0f7a3a; font-weight: 600">démo en ligne</a> ou estimez votre projet avec le <a href="/#simulateur" style="color: #0f7a3a; font-weight: 600">simulateur</a>.</p>
      </div>
      <p style="margin: 4px 0 0; font-size: 15px; color: #4a5260">QRMap · Yaoundé, Cameroun</p>
    </aside>
  </div>
</section>
@endsection
