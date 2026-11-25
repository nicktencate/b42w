@extends('layouts.web')

@section('title', 'Privacy')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Privacy</p>
            <h1>Alles wat prive is, moet ook zo blijven.</h1>
            <p></p>
            <img class="img"
                 height="100%"
                 role="img"
                 src="{{ asset('images/privacy_byte.png') }}" alt="Mascot Byte die tekst weg streept" />
        </div>
        <article class="overflow-auto mt-5">
            <h2>Privacyverklaring – beheer42</h2>
            <p><em>Laatst bijgewerkt: november 2026</em></p>
            <p>beheer42 hecht veel waarde aan de bescherming van jouw persoonsgegevens. In deze privacyverklaring leggen wij uit welke persoonsgegevens wij verzamelen, waarom wij dat doen, hoe wij deze beveiligen en welke rechten je hebt op grond van de Algemene Verordening Gegevensbescherming (AVG).</p>
            <hr>
            <h3>1. Wie zijn wij?</h3>
            <p><strong>beheer42</strong> is gevestigd te [Adres, Postcode en Plaats] en ingeschreven bij de Kamer van Koophandel onder nummer [KvK-nummer]. Wij zijn de verwerkingsverantwoordelijke voor de verwerking van persoonsgegevens zoals beschreven in deze verklaring.</p>
            <p>Voor vragen over deze privacyverklaring kun je contact opnemen via:</p>
            <ul>
                <li><strong>E-mail:</strong> [privacy@beheer42.nl]</li>
                <li><strong>Telefoon:</strong> [Telefoonnummer]</li>
                <li><strong>Website:</strong> [www.beheer42.nl]</li>
            </ul>
            <hr>
            <h3>2. Welke persoonsgegevens verwerken wij?</h3>
            <p>Wij verwerken persoonsgegevens wanneer je onze website bezoekt, een dienst afneemt of contact met ons opneemt. Het gaat om de volgende gegevens:</p>
            <ul>
                <li><strong>Contact- en accountgegevens:</strong> Voor- en achternaam, bedrijfsnaam, adresgegevens, telefoonnummer en e-mailadres.</li>
                <li><strong>Facturatie- en betaalgegevens:</strong> IBAN-rekeningnummer, tenaamstelling, btw-nummer en factuurhistorie.</li>
                <li><strong>Domeinregistratiegegevens:</strong> Gegevens die nodig zijn voor het registreren en beheren van domeinnamen bij registrars (zoals naam, e-mailadres en bedrijfsadres).</li>
                <li><strong>Technische en servergegevens:</strong> IP-adressen, inloggegevens voor controlepanelen, serverlogs, foutmeldingen en browsergegevens.</li>
                <li><strong>Communicatiegegevens:</strong> Inhoud van supporttickets, e-mails en telefoongesprekken.</li>
            </ul>
            <hr>
            <h3>3. Waarom verwerken wij deze gegevens (doeleinden en grondslagen)?</h3>
            <p>Wij verwerken persoonsgegevens uitsluitend op basis van een wettelijke grondslag uit de AVG:</p>
            <table>
                <thead><tr><th scope="col">Doeleinde</th><th scope="col">Gegevens</th><th scope="col">Wettelijke grondslag</th></tr></thead>
                <tbody>
                    <tr><td>Aanmaken en beheren van jouw hostingaccount en diensten</td><td>Contact-, account- en technische gegevens</td><td>Uitvoering van de overeenkomst</td></tr>
                    <tr><td>Registreren en verlengen van domeinnamen</td><td>Contact- en domeinregistratiegegevens</td><td>Uitvoering van de overeenkomst</td></tr>
                    <tr><td>Facturatie, betalingen en financiële administratie</td><td>Contact-, account- en betaalgegevens</td><td>Wettelijke verplichting (fiscale bewaarplicht)</td></tr>
                    <tr><td>Leveren van technische support en oplossen van storingen</td><td>Contact-, technische en communicatiegegevens</td><td>Uitvoering van de overeenkomst</td></tr>
                    <tr><td>Beveiligen van onze servers, netwerken en websites tegen misbruik (zoals DDoS-aanvallen of spam)</td><td>Technische en servergegevens (o.a. IP-adressen)</td><td>Gerechtvaardigd belang</td></tr>
                    <tr><td>Verzenden van serviceberichten en onderhoudsmeldingen</td><td>Contactgegevens</td><td>Uitvoering van de overeenkomst / Gerechtvaardigd belang</td></tr>
                </tbody>
            </table>
            <hr>
            <h3>4. Verwerkersovereenkomst (Hostingdata)</h3>
            <p>Wanneer je websites, e-mails of databases bij beheer42 host, sla je mogelijk zelf persoonsgegevens van jouw eigen klanten of bezoekers op onze servers op. In dat geval ben jij de verwerkingsverantwoordelijke en treedt <strong>beheer42</strong> op als <strong>verwerker</strong>.</p>
            <p>Hiervoor sluiten wij een standaard verwerkersovereenkomst af als onderdeel van onze algemene voorwaarden. Wij bekijken, gebruiken of delen de data op jouw hostingpakket nooit, tenzij dit strikt noodzakelijk is voor technische ondersteuning op jouw verzoek of op grond van een wettelijk bevel.</p>
            <hr>
            <h3>5. Delen van persoonsgegevens met derden</h3>
            <p>Wij verkopen jouw gegevens nooit aan derden. Wij delen gegevens alleen met partijen die noodzakelijk zijn voor onze dienstverlening:</p>
            <ul>
                <li><strong>Domeinnaamregisters en registrars:</strong> Zoals SIDN (.nl), DNS Belgium (.be) of ICANN voor het vastleggen van domeinnamen.</li>
                <li><strong>Datacenters en infrastructuurpartners:</strong> Voor de fysieke en netwerkhosting van onze servers (gevestigd binnen de Europese Economische Ruimte).</li>
                <li><strong>Betaaldienstverleners:</strong> Voor het verwerken van iDEAL-, creditcard- en incassobetalingen.</li>
                <li><strong>Boekhoud- en facturatiesoftware:</strong> Voor onze financiële administratie.</li>
            </ul>
            <p>Met partijen die namens ons gegevens verwerken, sluiten wij een verwerkersovereenkomst om eenzelfde niveau van beveiliging en vertrouwelijkheid te waarborgen.</p>
            <hr>
            <h3>6. Bewaartermijnen</h3>
            <p>Wij bewaren persoonsgegevens niet langer dan noodzakelijk is voor het doel waarvoor ze zijn verzameld:</p>
            <ul>
                <li><strong>Account- en klantgegevens:</strong> Gedurende de looptijd van de overeenkomst en tot maximaal 2 jaar na beëindiging daarvan, tenzij een langere termijn wettelijk verplicht is.</li>
                <li><strong>Factuur- en betaalgegevens:</strong> 7 jaar op grond van de wettelijke fiscale bewaarplicht van de Belastingdienst.</li>
                <li><strong>Server- en beveiligingslogs:</strong> Maximaal 30 tot 90 dagen, tenzij langer bewaren noodzakelijk is voor onderzoek naar een beveiligingsincident.</li>
                <li><strong>Back-ups:</strong> Back-ups van hostingomgevingen worden versleuteld opgeslagen en maximaal [bijv. 30] dagen bewaard.</li>
            </ul>
            <hr>
            <h3>7. Beveiliging van gegevens</h3>
            <p>beheer42 neemt passende technische en organisatorische maatregelen om misbruik, verlies, onbevoegde toegang en ongewenste openbaarmaking tegen te gaan, waaronder:</p>
            <ul>
                <li>Versleutelde verbindingen (TLS/SSL) voor websites, e-mail en controlepanelen.</li>
                <li>Twee-factor-authenticatie (2FA) voor klantaccounts en intern systeembeheer.</li>
                <li>Firewalls, DDoS-mitigatie en actieve monitoring van serverinfrastructuur.</li>
                <li>Strikte toegangsbeperking: alleen geautoriseerde medewerkers hebben toegang tot systemen wanneer dat nodig is voor beheer of support.</li>
            </ul>
            <hr>
            <h3>8. Cookies</h3>
            <p>Onze website gebruikt alleen functionele cookies die noodzakelijk zijn voor het goed laten werken van de website en het klantportaal, en privacyvriendelijke analytische cookies die geen inbreuk maken op jouw privacy. Plaatsen wij trackingcookies, dan vragen wij daarvoor vooraf jouw uitdrukkelijke toestemming.</p>
            <hr>
            <h3>9. Jouw rechten</h3>
            <p>Je hebt op grond van de AVG de volgende rechten met betrekking tot jouw persoonsgegevens:</p>
            <ul>
                <li><strong>Inzage, correctie en verwijdering:</strong> Je mag jouw gegevens opvragen, laten aanpassen of laten verwijderen (voor zover wij niet wettelijk verplicht zijn deze te bewaren).</li>
                <li><strong>Beperking en bezwaar:</strong> Je kunt bezwaar maken tegen verwerkingen op basis van gerechtvaardigd belang of vragen om de verwerking tijdelijk te beperken.</li>
                <li><strong>Gegevensoverdraagbaarheid:</strong> Je hebt het recht om gegevens die wij digitaal van jou verwerken in een gangbaar formaat op te vragen.</li>
            </ul>
            <p>Je kunt een verzoek sturen naar <strong>[privacy@beheer42.nl]</strong>. Wij reageren binnen vier weken op jouw verzoek. Ben je het niet eens met hoe wij met jouw gegevens omgaan? Dan heb je het recht een klacht in dienen bij de <strong>Autoriteit Persoonsgegevens</strong>.</p>
            <hr>
            <h3>10. Wijzigingen</h3>
            <p>beheer42 kan deze privacyverklaring aanpassen wanneer onze diensten of wet- en regelgeving wijzigen. De meest actuele versie vind je altijd op onze website.</p>
        </article>
    </div>
@endsection
