<?php
session_start();
include_once __DIR__ . '/includes/header.php';
?>

<style>
    .hero {
        background: linear-gradient(to right, #2196f3, #64b5f6);
        color: white;
        text-align: center;
        padding: 80px 20px;
    }
    .hero h1 {
        font-size: 42px;
        margin-bottom: 20px;
    }
    .hero p {
        font-size: 18px;
        max-width: 700px;
        margin: 0 auto 30px;
    }
    .hero a {
        background: white;
        color: #2196f3;
        padding: 12px 24px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        margin: 0 10px;
        display: inline-block;
        transition: 0.3s;
    }
    .hero a:hover {
        background: #e3f2fd;
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 30px;
        max-width: 1000px;
        margin: 60px auto;
        padding: 0 20px;
    }
    .feature-box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        text-align: center;
    }
    .feature-box h3 {
        margin-top: 10px;
        color: #2196f3;
    }
    .feature-box p {
        color: #555;
        font-size: 14px;
    }
</style>

<main>
    <section class="hero">
        <h1>🧼 Bun venit la BobHygiene</h1>
        <p>Magazinul tău inteligent pentru produse de igienă personală, susținut de AI. Simplifică-ți rutina. Primește remindere automate. Nu mai rămâi niciodată fără pastă de dinți.</p>
        <a href="/bobhygene/views/products.php">🛒 Vezi Produsele</a>
        <a href="/bobhygene/views/register.php">🧠 Activează Asistentul AI</a>
    </section>

    <section class="features">
       <div class="card">
    <img src="images/icons/ai_reminder.png" alt="AI" style="width:64px; height:64px; margin:auto;">
    <h3 class="title">Reminder Inteligent</h3>
    <p>AI-ul analizează consumul tău și te anunță exact când trebuie să reînnoiești produsele.</p>
</div>

<div class="card">
    <img src="images/icons/livrare_rapida.png" alt="Livrare" style="width:64px; height:64px; margin:auto;">
    <h3 class="title">Livrare Rapidă</h3>
    <p>Comenzile tale ajung în cel mai scurt timp. Nu mai faci drumuri inutile la magazin.</p>
</div>

<div class="card">
    <img src="images/icons/plati_sigur.png" alt="Plăți" style="width:64px; height:64px; margin:auto;">
    <h3 class="title">Plăți Sigure</h3>
    <p>Plătește cu Stripe sau ramburs. Totul este criptat și sigur pentru tine.</p>
</div>

    </section>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
