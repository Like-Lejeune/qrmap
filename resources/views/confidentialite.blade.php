{{-- resources/views/confidentialite.blade.php --}}
@extends('layouts.site')

@section('title', 'Politique de confidentialité — QRMap')
@section('description', "Quelles données QRMap collecte, pourquoi, combien de temps elles sont conservées et comment exercer vos droits.")

@section('content')
@include('partials.page-hero', ['kicker' => 'Données personnelles', 'title' => 'Politique de confidentialité', 'lead' => "En bref : pour vous guider, QRMap n'a besoin ni de votre nom, ni de votre position GPS, ni d'un compte. Dernière mise à jour : 23 décembre 2026."])

<section style="background: #f4f6f3">
  <div class="prose" style="max-width: 860px; margin: 0 auto; padding: 40px 32px 110px">

    <h2>Qui est responsable de vos données ?</h2>
    <p><strong>QRMap</strong>, Yaoundé, Cameroun, est responsable des traitements décrits ici. Pour toute question : <a href="mailto:contact@qrmap.app">contact@qrmap.app</a>.</p>
    <p>Les établissements qui utilisent QRMap (hôpitaux, administrations, entreprises…) restent responsables des informations qu'ils publient sur leurs plans.</p>

    <h2>Quelles données, pour quoi faire ?</h2>

    <h3>1. Quand vous scannez un QR code et naviguez dans un bâtiment</h3>
    <p>Aucun compte, aucun nom, aucune position GPS. Pour mesurer l'usage du service et le protéger contre les abus, nous enregistrons pour chaque scan :</p>
    <ul>
      <li>la date et l'heure du scan, et le QR code scanné ;</li>
      <li>le type d'appareil (mobile, tablette, ordinateur) et le navigateur utilisé ;</li>
      <li>l'adresse IP de connexion.</li>
    </ul>
    <p>Ces données servent à produire des statistiques de fréquentation pour l'établissement (nombre de scans, destinations les plus recherchées) et à assurer la sécurité du service. Elles sont <strong>supprimées automatiquement au bout de 12 mois</strong>.</p>
    <p>L'itinéraire est calculé sur votre téléphone ou sur nos serveurs à partir du plan du bâtiment ; votre trajet n'est pas associé à votre identité.</p>

    <h3>2. Quand vous utilisez le guide IA</h3>
    <p>La question que vous écrivez ou dictez (par exemple « Où est la radiologie ? ») est transmise, avec le plan du bâtiment, à un fournisseur de modèle d'intelligence artificielle pour générer la réponse. QRMap ne conserve pas l'historique de vos conversations.</p>
    <p><strong>N'indiquez pas d'informations personnelles ou médicales</strong> dans vos questions : elles ne sont pas nécessaires pour vous orienter.</p>

    <h3>3. Quand vous nous contactez ou utilisez le simulateur</h3>
    <p>Si vous remplissez le formulaire de contact, nous recevons les informations que vous saisissez : nom, organisation, téléphone, e-mail, type de bâtiment et message, ainsi que, le cas échéant, les paramètres de votre simulation.</p>
    <p>Elles servent uniquement à vous répondre et à préparer une proposition. Elles sont conservées <strong>3 ans après notre dernier échange</strong>, puis supprimées. Elles ne sont ni vendues ni cédées.</p>
    <p>Si vous nous écrivez sur WhatsApp, votre message transite par ce service, soumis à ses propres conditions.</p>

    <h3>4. Mesure d'audience du site</h3>
    <p>Le site qrmap.app utilise Google Analytics pour compter les visites et comprendre quelles pages sont utiles. Google peut déposer des cookies à cette fin. Vous pouvez les refuser à tout moment depuis les réglages de votre navigateur.</p>

    <h2>Avec qui ces données sont-elles partagées ?</h2>
    <ul>
      <li><strong>L'établissement</strong> dont vous avez scanné le QR code reçoit uniquement des statistiques globales, jamais votre adresse IP.</li>
      <li><strong>Nos prestataires techniques</strong>, dans la limite de ce qui est nécessaire : hébergement (Hostinger), fournisseur du modèle d'IA pour le guide, Google pour la mesure d'audience.</li>
    </ul>
    <p>Certains de ces prestataires sont situés hors du Cameroun. Ces transferts se font dans le respect de la loi applicable.</p>

    <h2>Sécurité</h2>
    <p>Les échanges avec le site sont chiffrés (HTTPS). L'accès aux données est limité aux membres de l'équipe qui en ont besoin.</p>

    <h2>Vos droits</h2>
    <p>Conformément à la <strong>loi n° 2024/017 du 23 décembre 2024 relative à la protection des données à caractère personnel au Cameroun</strong>, vous pouvez demander l'accès à vos données, leur rectification, leur suppression, ou vous opposer à leur traitement.</p>
    <p>Écrivez-nous à <a href="mailto:contact@qrmap.app">contact@qrmap.app</a> ; nous répondons dans un délai d'un mois. Vous pouvez également saisir l'Autorité de protection des données à caractère personnel.</p>

    <h2>Modifications</h2>
    <p>Cette politique peut évoluer avec le service. La date de dernière mise à jour figure en haut de la page.</p>
  </div>
</section>
@endsection
