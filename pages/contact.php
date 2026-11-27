<?php
$titrePage = 'Contact';
$pageActive = 'contact';
$cheminRacine = '../';
$fichierCss = 'contact.css';
require dirname(__DIR__) . '/components/header.php';
?>

<main class="contact-page">
    <section class="contact-section">
        <div class="container">
            <div class="contact-title">
                <h1>Me Contacter</h1>
                <span></span>
                <p>N'hésitez pas à me contacter pour toute question ou opportunité.</p>
            </div>

            <div class="contact-cards">
                <a class="contact-card" href="mailto:tomyspelle10@gmail.com">
                    <svg viewBox="0 0 64 64" aria-hidden="true">
                        <rect x="7" y="14" width="50" height="36" rx="5"></rect>
                        <path d="m9 19 23 17 23-17M9 46l15-13M55 46 40 33"></path>
                    </svg>
                    <h2>Email</h2>
                    <p>tomyspelle10@gmail.com</p>
                </a>

                <a class="contact-card" href="https://github.com/tomyspelle" target="_blank" rel="noreferrer">
                    <svg class="icon-filled" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 .8a11.4 11.4 0 0 0-3.6 22.2c.6.1.8-.2.8-.6v-2.2c-3.4.7-4.1-1.5-4.1-1.5-.5-1.4-1.3-1.8-1.3-1.8-1.1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.3-5.5-6A4.7 4.7 0 0 1 6 7.4c-.1-.3-.5-1.6.1-3.3 0 0 1-.3 3.1 1.2a10.8 10.8 0 0 1 5.7 0C17 3.8 18 4.1 18 4.1c.6 1.7.2 3 .1 3.3a4.7 4.7 0 0 1 1.2 3.3c0 4.6-2.8 5.7-5.5 6 .4.4.8 1.1.8 2.2v3.5c0 .4.2.7.8.6A11.4 11.4 0 0 0 12 .8Z"></path>
                    </svg>
                    <h2>GitHub</h2>
                    <p>github.com/tomyspelle</p>
                </a>

                <a class="contact-card" href="https://linkedin.com/in/tomy-spelle-0a470a386" target="_blank" rel="noreferrer">
                    <svg class="icon-filled" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5.4 7.8H1V22h4.4V7.8ZM3.2 1A2.6 2.6 0 1 0 3.2 6a2.6 2.6 0 0 0 0-5ZM22 13.9c0-4.3-2.3-6.4-5.3-6.4a4.6 4.6 0 0 0-4.2 2.3v-2H8.2V22h4.4v-7c0-1.9.3-3.7 2.7-3.7 2.3 0 2.3 2.2 2.3 3.8V22H22v-8.1Z"></path>
                    </svg>
                    <h2>LinkedIn</h2>
                    <p>linkedin.com/in/tomy-spelle-0a470a386</p>
                </a>

                <a class="contact-card contact-card--cv" href="../assets/cv-tomy-spelle.pdf" download>
                    <svg viewBox="0 0 64 64" aria-hidden="true">
                        <path d="M17 6h21l12 12v38H17z"></path>
                        <path d="M38 6v13h12M25 32h17M25 40h17M25 48h11"></path>
                    </svg>
                    <h2>CV</h2>
                    <p>Télécharger (PDF)</p>
                </a>
            </div>
        </div>
    </section>
</main>
