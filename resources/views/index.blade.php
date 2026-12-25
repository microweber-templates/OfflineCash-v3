<?php
/*
type: layout
content_type: static
name: Home
position: 1
description: Home
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OFFLINE CA$H</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&family=Actor&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/offlinecash.css') }}?v=1">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
</head>
<body class="OfflineCash">

    <header class="oc-header">
        <div class="oc-wrap">
            <a class="oc-brand" href="{{ site_url() }}">OFFLINE CA$H</a>
            <nav class="oc-nav" aria-label="Primary">
                <module type="menu" name="OfflineCash Header Menu" template="bootstrap" id="header-menu"/>
            </nav>
            <div class="oc-header-cta">
                <module type="btn" id="header-reserve-btn" button_text="Reserve now" button_style="btn-primary"/>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            {{-- Section 1 — hero (legacy content/skin-28) --}}
            <section class="oc-section oc-hero text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h1 class="oc-hero-title">Bitcoin that's easy to save, spend<br>and hold in a self-sovereign way.</h1>
                            <div class="oc-hero-cta">
                                <module type="btn" id="hero-reserve-btn" button_text="Reserve now" button_style="btn-primary"/>
                            </div>
                            <img class="oc-hero-img" src="{{ template_asset('img/about-hero_1.jpg') }}" alt="Offline Cash Bitcoin Note">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 2 — tangible bitcoin (legacy content/skin-7) --}}
            <section class="oc-section oc-tangible">
                <div class="container">
                    <div class="row d-flex justify-content-center justify-content-md-between align-items-center">
                        <div class="col-12 col-sm-10 col-md-6 col-lg-5 mb-4">
                            <h2 class="oc-tangible-title">Tangible Bitcoin anyone<br>is empowered to hold</h2>
                        </div>
                        <div class="col-12 col-sm-10 col-md-6 col-lg-6 mb-4">
                            <p class="oc-tangible-text">Reach out and touch bitcoin <i class="mw-icon mdi mdi-bitcoin"></i> Bitcoin. No accounts, no custodians, just censorship resistant money everyone can use.</p>
                            <module type="btn" id="tangible-reserve-btn" button_text="Reserve now" button_style="btn-outline"/>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 3 — scrolling picture gallery (legacy gallery/skin-23 -> pictures module) --}}
            <section class="oc-section oc-gallery-strip p-0">
                <div class="container-fluid px-0">
                    <div class="row">
                        <div class="col-12">
                            <module type="pictures" template="skin-3" id="home-gallery"/>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 4 — cold storage copy (legacy titles/skin-5) --}}
            <section class="oc-section oc-copy">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-lg-7 mx-auto">
                            <h3 class="oc-copy-title">Electronic cold storage<br>meets secure printing.</h3>
                            <p class="oc-copy-text">We've combined currency-grade printing with secure NFC chips to create the easiest to use cold storage product.</p>
                            <p class="oc-copy-text">The Bitcoin Note uses a multisig that combines a local encrypted key with a private key that you generate. The stored Bitcoin is only claimable when the holder cuts the note.</p>
                            <p class="oc-copy-text">If you receive a note that you want to keep in cold storage, you can re-key it from entropy you generate. After expiration only the locally stored user generated private key can access the funds.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 5 — two product images (legacy gallery/skin-8) --}}
            <section class="oc-section oc-two-up">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-10 col-md-7 mx-auto mb-5">
                            <img class="oc-rounded-img" src="{{ template_asset('img/about-two-images-1.jpg') }}" alt="Bitcoin Note front">
                        </div>
                        <div class="col-sm-10 col-md-5 mx-auto mb-5">
                            <img class="oc-rounded-img" src="{{ template_asset('img/about-two-images-2.jpg') }}" alt="Bitcoin Note detail">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 6 — feature grid over phone image (legacy header/skin-3) --}}
            <section class="oc-section oc-features">
                <div class="container">
                    <div class="row d-flex align-items-center">
                        <div class="col-sm-10 col-md-8 col-lg-4 mx-auto py-4 text-center">
                            <img class="oc-phone" src="{{ template_asset('img/about-phone.png') }}" alt="Offline Cash mobile app">
                        </div>
                        <div class="col-12 col-lg-7 py-4">
                            <div class="row">
                                <div class="col-md-6 oc-feature">
                                    <h4>Key Rotation</h4>
                                    <p>Anytime you receive a new Bitcoin Note you can rotate the user key. Put it in cold storage and you are the only one who can claim funds after the multisig expires.</p>
                                </div>
                                <div class="col-md-6 oc-feature">
                                    <h4>Limited First Edition</h4>
                                    <p>The first release of the Bitcoin Note will only be 2100 packs of low serial number notes. Each pack will include a single note of each denomination.</p>
                                </div>
                                <div class="col-md-6 oc-feature">
                                    <h4>Resilient</h4>
                                    <p>Printed on a synthetic paper that can't easily be ripped or torn like fiat, Bitcoin notes are designed to be durable for years to come. Whether you store them in a safety deposit box or wallet.</p>
                                </div>
                                <div class="col-md-6 oc-feature">
                                    <h4>Denominated</h4>
                                    <p>Like fiat cash, the Bitcoin Note is issued in accessible denominations including 1, 2, 5 and 10 mBTC. You don't need to be an expert to easily count how much Bitcoin you hold.</p>
                                </div>
                                <div class="col-md-6 oc-feature">
                                    <h4>Secure Printing</h4>
                                    <p>The Bitcoin Note includes printed features typically only reserved for fiat cash. This includes detailed microtext, gold foil and raised intaglio print that you can feel.</p>
                                </div>
                                <div class="col-md-6 oc-feature">
                                    <h4>Multisig</h4>
                                    <p>Generate your own key that's combined with a local encrypted key. We release the decryption key when the note is cut.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Section 7 — secure printing band (legacy header/skin-4) --}}
            <section class="oc-section oc-band p-0">
                <div class="oc-band-img" style="background-image:url('{{ template_asset('img/about-secure.jpg') }}')"></div>
            </section>

            {{-- Section 8 — feedback / contact (legacy contacts/skin-9) --}}
            <section class="oc-section oc-contact">
                <div class="container">
                    <div class="oc-contact-card mx-auto text-center">
                        <div class="row">
                            <div class="col-lg-6 mx-auto">
                                <h3 class="oc-contact-title">Feedback</h3>
                                <p>There is something about parenthood that gives us a sense of history and a deeply rooted desire to send on into the next generation the great.</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-lg-7 mx-auto">
                                <module type="contact_form" template="skin-5" id="home-contact-form"/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-lg-6 mx-auto mt-2">
                                <a href="mailto:info@company.com">info@company.com</a>
                                <p class="mb-0 mt-3">6100 Your address here<br>Palo Alto, CA</p>
                                <module type="social_links" template="skin-5" id="home-social-links"/>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="oc-footer">
        <div class="oc-wrap oc-footer-inner">
            <a class="oc-brand oc-footer-brand" href="{{ site_url() }}">OFFLINE CA$H</a>
            <nav class="oc-footer-nav" aria-label="Footer">
                <module type="menu" name="OfflineCash Footer Menu" template="bootstrap" id="footer-menu"/>
            </nav>
            <div class="edit oc-footer-social" rel="global" field="footer_social">
                <module type="social_links" template="skin-5" id="footer-social-links"/>
            </div>
        </div>
        <p class="oc-copy">&copy; All Rights Reserved.</p>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" aria-label="Back to top"><i class="mdi mdi-arrow-up mdi-18px"></i></button>

    <script>
        (function () {
            var btn = document.getElementById('to-top');
            if (!btn) return;
            window.addEventListener('scroll', function () {
                btn.style.display = window.scrollY > 400 ? 'flex' : 'none';
            });
            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();
    </script>

</body>
</html>
