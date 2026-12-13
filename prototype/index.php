<?php
require_once __DIR__ . '/layout.php';
page_header('Αρχική', true);
?>
<main class="home">
    <section class="intro" aria-labelledby="library-title">
        <div class="intro-copy">
            <p class="dateline">Από το 1835</p>
            <h1 id="library-title">Δημοτική<br>Βιβλιοθήκη</h1>
            <p>Γνωρίστε την ιστορία της Αθήνας μέσα από βιβλία, παλιές εφημερίδες
               και φωτογραφικά αρχεία. Στα δύο αναγνωστήρια της βιβλιοθήκης
               θα βρείτε χώρο για διάβασμα και μελέτη.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a class="button" href="dashboard.php">Πίνακας ελέγχου</a>
            <?php else: ?>
                <div class="intro-actions">
                    <a class="button" href="register.php">Εγγραφή</a>
                    <a class="text-link" href="login.php">Σύνδεση</a>
                </div>
            <?php endif; ?>
        </div>
        <img class="intro-image" src="pictures/library.jpg" width="1006" height="666"
             alt="Αναγνωστήριο με σειρές από ξύλινα τραπέζια και πράσινα φωτιστικά.">
    </section>
    <section class="visit" id="visit" aria-labelledby="visit-title">
        <div class="visit-info">
            <h2 id="visit-title">Επίσκεψη</h2>
            <address>
                <strong>Δομοκού 2</strong><br>
                Σταθμός Λαρίσης, Αθήνα 104 40
            </address>
            <p>Εξυπηρέτηση αναγνωστών<br><a href="tel:+302101234567">210 123 4567</a></p>
            <a class="text-link" href="https://opanda.gr/index.php/ipodomes-opanda/item/kentriki-dimotiki-vivliothiki">Ωράριο και πληροφορίες επίσκεψης</a>
        </div>
        <div id="map" aria-label="Χάρτης της βιβλιοθήκης">
            <noscript><a href="https://www.openstreetmap.org/?mlat=37.994014&amp;mlon=23.721463#map=17/37.994014/23.721463">Άνοιγμα χάρτη</a></noscript>
        </div>
    </section>
</main>
<?php page_footer(); ?>
