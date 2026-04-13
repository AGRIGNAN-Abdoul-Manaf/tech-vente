<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termes et Conditions - TechVente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #0b1a30;
            color: #cbd5e1;
            font-family: 'Roboto', 'Arial', sans-serif;
            padding: 40px 0;
        }
        .terms-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #152744;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        h1, h2, h3 {
            color: #ffffff;
            font-weight: 700;
        }
        h1 {
            border-bottom: 2px solid #5aa406;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        h2 {
            margin-top: 30px;
            font-size: 1.4rem;
            color: #1e88e5;
        }
        p, li {
            line-height: 1.8;
            font-size: 1.05rem;
        }
        ul {
            margin-bottom: 20px;
        }
        .btn-back {
            display: inline-block;
            margin-top: 30px;
            background-color: #1e3557;
            color: #fff;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-back:hover {
            background-color: #2a4c80;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="terms-container">
    <h1>Conditions Générales d'Utilisation (CGU)</h1>
    
    <p>Bienvenue sur l'application <strong>TechVente</strong>. L'utilisation de cet espace (Système ERP/POS) est strictement encadrée par les présentes conditions générales d'utilisation. En créant un compte ou en accédant à nos services, vous acceptez d'être lié par ces termes.</p>

    <h2>1. Accès au service</h2>
    <p>Ce système est un logiciel métier privé. L'accès est restreint aux employés (Vendeurs) et aux cadres (Administrateurs) de la société. Le prêt de compte, le partage de mots de passe, ou la tentative d'intrusion depuis l'extérieur sont formellement interdits et justifient une cessation de fonction.</p>

    <h2>2. Traitement des ventes et facturation</h2>
    <ul>
        <li>En tant que Vendeur, vous vous engagez à enregistrer chaque transaction client fidèlement sur l'interface de "Nouvelle Vente".</li>
        <li>Toute application de "Remise" doit avoir été validée par la direction. Une liste des remises anormales est automatiquement remontée au gérant.</li>
        <li>Les taux de TVA ne doivent être modifiés que lors de ventes professionnelles B2B justifiées par un numéro SIRET/SIREN valide du client.</li>
    </ul>

    <h2>3. Confidentialité des données (RGPD)</h2>
    <p>Toutes les informations concernant les clients (numéros de téléphone, emails, historique de facturation) contenues dans cet outil sont la propriété stricte de TechVente. Vous vous engagez à ne jamais exporter, copier ou réutiliser ces données à des fins personnelles ou pour le compte d'une tierce entité.</p>

    <h2>4. Mouvements de stock</h2>
    <p>Le système enregistre automatiquement une trace nominative (horodatée) chaque fois que vous provoquez un mouvement de stock (via une vente ou via l'interface Admin d'inventaire). Toutes falsifications ou annulations de vente abusives feront l'objet d'audits internes.</p>

    <h2>5. Responsabilité de l'administrateur</h2>
    <p>L'Administrateur possède les droits de suppression et de restitution des stocks. L'utilisation de ces droits est sous sa pleine responsabilité en cas de litige fiscal.</p>

    <a href="{{ route('register') }}" class="btn-back"><i class="bi bi-arrow-left"></i> Retour à l'inscription</a>

    <div class="text-center mt-5 text-muted small">
        <p>&copy; {{ date('Y') }} TechVente Corp. Tous droits réservés.</p>
    </div>
</div>

</body>
</html>
