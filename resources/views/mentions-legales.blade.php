{{-- resources/views/mentions-legales.blade.php --}}
@extends('layouts.site')

@section('title', 'Mentions légales — QRMap')
@section('description', "Mentions légales du site qrmap.app : éditeur, hébergeur, propriété intellectuelle et droit applicable.")

@section('content')
@include('partials.page-hero', ['kicker' => 'Informations légales', 'title' => 'Mentions légales', 'lead' => 'Dernière mise à jour : 23 décembre 2026'])

<section style="background: #f4f6f3">
  <div class="prose" style="max-width: 860px; margin: 0 auto; padding: 40px 32px 110px">

    <h2>Éditeur du site</h2>
    <p>Le site <strong>qrmap.app</strong> et le service QRMap sont édités par <strong>QRMap</strong>, Yaoundé, Cameroun.</p>
    <ul>
      <li>Forme juridique et immatriculation : [à compléter — forme, numéro RCCM et NIU]</li>
      <li>Adresse : [à compléter — adresse postale], Yaoundé, Cameroun</li>
      <li>E-mail : <a href="mailto:contact@qrmap.app">contact@qrmap.app</a></li>
      <li>Téléphone / WhatsApp : <a href="https://wa.me/237695249549">+237 695 249 549</a></li>
    </ul>
    <p><strong>Directeur de la publication :</strong> Yves Jourdan Fouda Ondoa, fondateur.</p>

    <h2>Hébergement</h2>
    <p>Le site est hébergé par <strong>Hostinger International Ltd.</strong>, 61 Lordou Vironos Street, 6023 Larnaca, Chypre — <a href="https://www.hostinger.com" rel="noopener">www.hostinger.com</a>.</p>

    <h2>Propriété intellectuelle</h2>
    <p>Le nom QRMap, le logo, les textes, illustrations, captures d'écran, vidéos et le logiciel accessibles sur ce site sont la propriété de QRMap, sauf mention contraire. Toute reproduction ou réutilisation, totale ou partielle, sans autorisation écrite préalable est interdite.</p>
    <p>Les plans de bâtiments affichés dans le service appartiennent aux établissements qui les ont confiés à QRMap ; ils ne sont utilisés que pour fournir la navigation dans ces bâtiments.</p>

    <h2>Responsabilité</h2>
    <p>QRMap s'efforce de fournir des informations exactes et des itinéraires fiables. Les itinéraires sont proposés à titre d'aide à l'orientation : ils reposent sur les plans fournis par chaque établissement et ne remplacent ni la signalisation réglementaire, ni les consignes de sécurité et d'évacuation affichées sur place.</p>
    <p>Les estimations du simulateur sont indicatives et dépendent des hypothèses saisies ; seul un devis signé engage QRMap.</p>

    <h2>Liens</h2>
    <p>Le site peut contenir des liens vers des sites tiers. QRMap n'exerce aucun contrôle sur leur contenu et n'en assume pas la responsabilité.</p>

    <h2>Données personnelles</h2>
    <p>Le traitement de vos données est décrit dans notre <a href="/confidentialite">politique de confidentialité</a>.</p>

    <h2>Droit applicable</h2>
    <p>Les présentes mentions sont régies par le droit camerounais. À défaut de règlement amiable, tout litige relève des juridictions compétentes de Yaoundé.</p>
  </div>
</section>
@endsection
