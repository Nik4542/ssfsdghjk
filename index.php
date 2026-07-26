<?php
$cssVersion = (string) filemtime(__DIR__ . '/assets/css/style.css');
$jsVersion = (string) filemtime(__DIR__ . '/assets/js/main.js');

$services = [
    [
        'value' => 'landing',
        'title' => 'Landingpages',
        'text' => 'Klare Seiten fuer Angebote, Aktionen oder Dienstleistungen, die Besucher gezielt zur Anfrage fuehren.',
        'icon' => 'window',
    ],
    [
        'value' => 'portfolio',
        'title' => 'Portfolio-Websites',
        'text' => 'Professionelle Auftritte fuer Selbststaendige, Kreative und Fachleute, die ihre Arbeit sichtbar machen wollen.',
        'icon' => 'grid',
    ],
    [
        'value' => 'business',
        'title' => 'Business-Websites',
        'text' => 'Serioese Websites fuer kleine Unternehmen, Studios und lokale Anbieter mit klarer Struktur und Kontaktbereich.',
        'icon' => 'briefcase',
    ],
    [
        'value' => 'mobile',
        'title' => 'Responsive Design',
        'text' => 'Mobile-first Layouts, die auf Smartphones, Tablets und Desktop sauber und ruhig funktionieren.',
        'icon' => 'devices',
    ],
    [
        'value' => 'redesign',
        'title' => 'Redesign',
        'text' => 'Modernisierung bestehender Websites mit besserer Nutzerfuehrung, mehr Vertrauen und frischer Optik.',
        'icon' => 'refresh',
    ],
    [
        'value' => 'animation',
        'title' => 'Animationen',
        'text' => 'Dezente Bewegungen und Interaktionen, die eine Website lebendiger machen, ohne sie zu ueberladen.',
        'icon' => 'spark',
    ],
];

$approachItems = [
    [
        'number' => '01',
        'title' => 'Struktur',
        'text' => 'Wir klaeren zuerst Ziel, Inhalt und Weg zur Anfrage.',
    ],
    [
        'number' => '02',
        'title' => 'Design',
        'text' => 'Danach entsteht ein ruhiges Layout mit klarer visueller Richtung.',
    ],
    [
        'number' => '03',
        'title' => 'Umsetzung',
        'text' => 'Die Website wird sauber umgesetzt, mobil optimiert und startbereit gemacht.',
    ],
];

$concepts = [
    [
        'title' => 'Landingpage',
        'text' => 'Klare Botschaft, starker erster Eindruck und ein Aufbau, der Vertrauen schafft und Besucher zur Aktion fuehrt.',
        'class' => 'concept-preview-landing',
        'thumbnail' => 'assets/images/landingpage-concept-hq.png',
        'scroll' => false,
        'images' => [
            [
                'src' => 'assets/images/landingpage-concept-hq.png',
                'alt' => 'Vollstaendiges Beispiel fuer ein Landingpage-Konzept',
            ],
        ],
    ],
    [
        'title' => 'Portfolio',
        'text' => 'Praesentation von Arbeiten mit Fokus auf Aesthetik, Struktur und ein hochwertiges Nutzererlebnis.',
        'class' => 'concept-preview-portfolio',
        'thumbnail' => 'assets/images/portfolio-concept-start.png',
        'scroll' => true,
        'images' => [
            [
                'src' => 'assets/images/portfolio-concept-full-v2.png',
                'alt' => 'Vollstaendiges, vertikal verbundenes Portfolio-Konzept',
            ],
        ],
    ],
    [
        'title' => 'Business-Website',
        'text' => 'Informativ, vertrauenswuerdig und professionell. Ideal fuer Unternehmen, die ihre Leistungen klar zeigen moechten.',
        'class' => 'concept-preview-business',
        'thumbnail' => 'assets/images/business-cafe-concept-start.png',
        'scroll' => true,
        'images' => [
            [
                'src' => 'assets/images/business-cafe-concept-full.png',
                'alt' => 'Vollstaendiges Business-Website-Konzept',
            ],
        ],
    ],
];
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Nikita Web erstellt moderne Websites fuer Selbststaendige und kleine Unternehmen.">
    <title>Nikita Web - Moderne Websites fuer Unternehmen</title>
    <link rel="icon" href="assets/images/web-developer-logo-mark.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo htmlspecialchars($cssVersion, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>
    <a class="skip-link" href="#main">Zum Inhalt springen</a>

    <header class="site-header" data-header>
        <div class="container nav-shell">
            <a class="brand" href="#start" aria-label="Nikita Web - Startseite">
                <span class="brand-text">Nikita <strong>Web</strong></span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Menue oeffnen" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="primary-nav" aria-label="Hauptnavigation" data-nav>
                <a href="#start">Startseite</a>
                <a href="#services">Leistungen</a>
                <a href="#concepts">Beispiele</a>
                <a href="#contact">Kontakt</a>
                <a class="nav-cta" href="#contact">Kontakt aufnehmen</a>
            </nav>
        </div>
    </header>

    <main id="main">
        <section class="hero section" id="start">
            <div class="container hero-grid">
                <div class="hero-copy" data-reveal>
                    <p class="hero-code">// Nikita Web</p>
                    <h1>Moderne Websites fuer Unternehmen und kleine Betriebe</h1>
                    <p class="hero-subtitle">
                        Ich gestalte benutzerfreundliche Websites, die ueberzeugen - mit responsivem Design,
                        durchdachter Struktur und einem reibungslosen Nutzererlebnis.
                    </p>

                    <div class="hero-tags" aria-label="Schwerpunkte">
                        <span>Webdesign</span>
                        <span>Responsive Design</span>
                        <span>Animation</span>
                    </div>

                    <div class="hero-actions">
                        <a class="button button-primary" href="#contact">Kontakt aufnehmen</a>
                    </div>

                    <div class="hero-proof" aria-label="Schwerpunkte der Umsetzung">
                        <span><strong>01</strong> Klarer Aufbau</span>
                        <span><strong>02</strong> Mobile optimiert</span>
                        <span><strong>03</strong> Anfragebereit</span>
                    </div>
                </div>

                <div class="hero-visual" aria-label="Website Beispiele" data-reveal>
                    <span class="accent-corner accent-corner-top" aria-hidden="true"></span>
                    <span class="accent-corner accent-corner-bottom" aria-hidden="true"></span>

                    <figure class="visual-card visual-card-main">
                        <img src="assets/images/business-cafe-concept-start.png" alt="Business-Website auf einem Laptop">
                    </figure>

                    <figure class="visual-card visual-card-top">
                        <img src="assets/images/portfolio-concept-start.png" alt="Portfolio-Konzept auf einem Desktop-Bildschirm">
                    </figure>

                    <figure class="visual-card visual-card-phone">
                        <img src="assets/images/business-cafe-concept-start.png" alt="Mobile Website Vorschau">
                    </figure>
                </div>
            </div>
        </section>

        <section class="approach-band" aria-label="Arbeitsweise">
            <div class="container approach-shell">
                <p class="section-code" data-reveal>// aus Idee wird Website</p>
                <div class="approach-grid">
                    <?php foreach ($approachItems as $item): ?>
                        <article class="approach-item" data-reveal>
                            <span><?php echo htmlspecialchars($item['number'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <div>
                                <h2><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <p><?php echo htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section" id="services">
            <div class="container">
                <div class="services-intro" data-reveal>
                    <div>
                        <p class="eyebrow">Leistungen</p>
                        <h2>Leistungen fuer Ihren Webauftritt</h2>
                    </div>
                    <p>
                        Moderne Websites, die nicht nur gut aussehen, sondern Ihre Ziele verstaendlich
                        machen - individuell, performant und auf den Punkt.
                    </p>
                </div>

                <div class="services-grid">
                    <?php foreach ($services as $service): ?>
                        <article
                            class="service-card"
                            role="button"
                            tabindex="0"
                            aria-label="<?php echo htmlspecialchars($service['title'] . ' anfragen', ENT_QUOTES, 'UTF-8'); ?>"
                            data-reveal
                            data-service-card
                            data-service-target="<?php echo htmlspecialchars($service['value'], ENT_QUOTES, 'UTF-8'); ?>"
                        >
                            <span class="service-icon service-icon-<?php echo htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></span>
                            <div>
                                <h3><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p><?php echo htmlspecialchars($service['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                            <span class="card-arrow" aria-hidden="true">-></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section examples-section" id="concepts">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Beispiele</p>
                    <h2>Beispiele &amp; Konzepte</h2>
                    <p>
                        Eine Auswahl an Konzepten, die zeigen, wie durch Design, Struktur und Technologie
                        professionelle Webloesungen entstehen - individuell, modern und wirkungsvoll.
                    </p>
                </div>

                <div class="concepts-grid">
                    <?php foreach ($concepts as $concept): ?>
                        <article class="concept-card" data-reveal>
                            <button
                                class="concept-preview concept-preview-button <?php echo htmlspecialchars($concept['class'], ENT_QUOTES, 'UTF-8'); ?>"
                                type="button"
                                aria-label="<?php echo htmlspecialchars($concept['title'] . ' ansehen', ENT_QUOTES, 'UTF-8'); ?>"
                                data-lightbox-src="<?php echo htmlspecialchars($concept['images'][0]['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lightbox-alt="<?php echo htmlspecialchars($concept['images'][0]['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?php if ($concept['scroll']): ?>
                                    data-lightbox-scroll
                                <?php endif; ?>
                            >
                                <img
                                    src="<?php echo htmlspecialchars($concept['thumbnail'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt=""
                                    loading="lazy"
                                >
                                <span class="preview-open" aria-hidden="true">&nearr;</span>
                            </button>
                            <h3><?php echo htmlspecialchars($concept['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($concept['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <button
                                class="concept-link"
                                type="button"
                                data-lightbox-src="<?php echo htmlspecialchars($concept['images'][0]['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lightbox-alt="<?php echo htmlspecialchars($concept['images'][0]['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?php if ($concept['scroll']): ?>
                                    data-lightbox-scroll
                                <?php endif; ?>
                            >
                                Mehr ansehen <span aria-hidden="true">&rsaquo;</span>
                            </button>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section contact-section" id="contact">
            <div class="container contact-layout">
                <div class="contact-copy" data-reveal>
                    <p class="eyebrow">Kontakt</p>
                    <h2>Lassen Sie uns Ihr Projekt besprechen</h2>
                    <p>
                        Sie haben eine Idee oder ein konkretes Projekt? Schreiben Sie mir kurz, worum es geht.
                        Ich melde mich zurueck und sage Ihnen, welche Loesung am besten passt.
                    </p>

                    <div class="contact-map" aria-hidden="true">
                        <span class="map-pin"></span>
                    </div>
                </div>

                <form class="contact-form" id="contact-form" action="api/contact.php" method="post" novalidate data-contact-form data-reveal>
                    <div class="form-row">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" autocomplete="name" placeholder="Ihr vollstaendiger Name" required minlength="2">
                        <small class="field-error" data-error-for="name"></small>
                    </div>

                    <div class="form-row">
                        <label for="contact_method">E-Mail oder Telegram</label>
                        <input id="contact_method" name="contact_method" type="text" autocomplete="email" placeholder="ihre@email.de oder @telegramname" required minlength="3">
                        <small class="field-error" data-error-for="contact_method"></small>
                    </div>

                    <div class="form-row form-row-service">
                        <label id="service_type_label" for="service_type">Projektart</label>
                        <div class="service-picker" data-service-picker>
                            <select class="service-native-select" id="service_type" name="service_type" required data-service-select tabindex="-1" aria-hidden="true">
                                <option value="">Bitte waehlen</option>
                                <option value="landing">Landingpage</option>
                                <option value="portfolio">Portfolio</option>
                                <option value="business">Firmenwebsite</option>
                                <option value="animation">Website-Animationen</option>
                                <option value="mobile">Mobile Optimierung</option>
                                <option value="redesign">Redesign</option>
                                <option value="other">Andere Anfrage</option>
                            </select>

                            <button class="service-picker-trigger" type="button" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="service_type_label service_type_current" data-service-trigger>
                                <span id="service_type_current" data-service-label>Bitte waehlen</span>
                                <span class="service-picker-icon" aria-hidden="true"></span>
                            </button>

                            <div class="service-picker-panel" role="listbox" aria-labelledby="service_type_label" hidden data-service-panel>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="landing"><span>01</span><strong>Landingpage</strong></button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="portfolio"><span>02</span><strong>Portfolio</strong></button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="business"><span>03</span><strong>Firmenwebsite</strong></button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="animation"><span>04</span><strong>Website-Animationen</strong></button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="mobile"><span>05</span><strong>Mobile Optimierung</strong></button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="redesign"><span>06</span><strong>Redesign</strong></button>
                                <button class="service-option" type="button" role="option" aria-selected="false" data-service-value="other"><span>07</span><strong>Andere Anfrage</strong></button>
                            </div>
                        </div>
                        <small class="field-error" data-error-for="service_type"></small>
                    </div>

                    <div class="form-row">
                        <label for="message">Nachricht</label>
                        <textarea id="message" name="message" rows="5" placeholder="Beschreiben Sie Ihr Projekt oder Ihre Anfrage ..." required minlength="10"></textarea>
                        <small class="field-error" data-error-for="message"></small>
                    </div>

                    <button class="button button-primary form-submit" type="submit">Anfrage senden</button>
                    <p class="privacy-note">Ihre Daten werden vertraulich behandelt und nicht an Dritte weitergegeben.</p>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                </form>

                <aside class="contact-info" data-reveal>
                    <button type="button" class="contact-info-item" data-contact-channel="E-Mail">
                        <span class="contact-info-icon">Mail</span>
                        <span><strong>E-Mail</strong><small>Direkt im Formular angeben</small></span>
                    </button>
                    <button type="button" class="contact-info-item" data-contact-channel="Telegram">
                        <span class="contact-info-icon">TG</span>
                        <span><strong>Telegram</strong><small>@telegramname eintragen</small></span>
                    </button>
                    <button type="button" class="contact-info-item" data-contact-channel="WhatsApp">
                        <span class="contact-info-icon">24h</span>
                        <span><strong>Schnelle Rueckmeldung</strong><small>In der Regel innerhalb von 24 Stunden.</small></span>
                    </button>
                    <div class="contact-info-item contact-info-static">
                        <span class="contact-info-icon">Info</span>
                        <span><strong>Kostenloses Erstgespraech</strong><small>Wir klaeren gemeinsam, was fuer Ihr Projekt sinnvoll ist.</small></span>
                    </div>
                </aside>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p class="footer-brand">&copy; 2026 Nikita Web</p>
            <nav class="footer-links" aria-label="Rechtliche Informationen">
                <a href="#footer-notice" data-legal-link="Impressum">Impressum</a>
                <a href="#footer-notice" data-legal-link="Datenschutz">Datenschutz</a>
                <a href="#footer-notice" data-legal-link="Cookie-Einstellungen">Cookie-Einstellungen</a>
            </nav>
            <p class="footer-notice" id="footer-notice" aria-live="polite" data-footer-notice></p>
        </div>
    </footer>

    <div class="image-lightbox" role="dialog" aria-modal="true" aria-label="Konzeptvorschau" hidden data-lightbox>
        <button class="lightbox-close" type="button" aria-label="Vorschau schliessen" data-lightbox-close>&times;</button>
        <button class="lightbox-nav lightbox-prev" type="button" aria-label="Vorheriges Bild" hidden data-lightbox-prev>&lsaquo;</button>
        <div class="lightbox-content">
            <img src="" alt="" data-lightbox-image>
        </div>
        <button class="lightbox-nav lightbox-next" type="button" aria-label="Naechstes Bild" hidden data-lightbox-next>&rsaquo;</button>
        <p class="lightbox-counter" hidden data-lightbox-counter></p>
    </div>

    <script src="assets/js/main.js?v=<?php echo htmlspecialchars($jsVersion, ENT_QUOTES, 'UTF-8'); ?>" defer></script>
</body>
</html>
