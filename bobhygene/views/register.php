<?php
session_start();
include(__DIR__ . '/../config/baseConnecting.php');
include(__DIR__ . '/../includes/header.php');
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Înregistrare cont</h2>
    <form action="/bobhygene/controllers/register_process.php" method="POST" id="registerForm">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Parolă</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="ai_assist" name="ai_assist" value="1">
            <label class="form-check-label" for="ai_assist">Activează AI Assistance (cost 5 lei)</label>
        </div>

        <div id="ai_section" class="border p-3 mb-3 rounded bg-light" style="display: none">
            <label class="form-label">Tipologie gospodărie</label>
            <select class="form-select" name="household_type" id="household_type">
                <option value="">Selectează</option>
                <option value="1_adult">1 adult</option>
                <option value="2_adulti">2 adulți</option>
                <option value="2_adulti_1_copil">2 adulți + 1 copil</option>
                <option value="2_adulti_2_copii">2 adulți + 2 copii</option>
                <option value="2_adulti_1_adolescent">2 adulți + 1 adolescent</option>
                <option value="2_adulti_2_adolescenti">2 adulți + 2 adolescenți</option>
                <option value="1_adult_1_copil">1 adult + 1 copil</option>
                <option value="1_adult_1_adolescent">1 adult + 1 adolescent</option>
                <option value="3_adulti">3 adulți</option>
                <option value="1_adult_2_copii">1 adult + 2 copii</option>
                <option value="personalizat">Personalizat</option>
            </select>

            <div id="custom_fields" class="mt-3" style="display: none">
                <label class="form-label">Completează manual:</label>
                <div class="row">
                    <div class="col">
                        <input type="number" name="men" class="form-control" placeholder="Bărbați">
                    </div>
                    <div class="col">
                        <input type="number" name="women" class="form-control" placeholder="Femei">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col">
                        <input type="number" name="children" class="form-control" placeholder="Copii (<12 ani)">
                    </div>
                    <div class="col">
                        <input type="number" name="teens" class="form-control" placeholder="Adolescenți (13-18 ani)">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">Înregistrează-te</button>
    </form>
</div>

<script>
const aiToggle = document.getElementById('ai_assist');
const aiSection = document.getElementById('ai_section');
const confetti = window.confetti;
const householdSelect = document.getElementById('household_type');
const customFields = document.getElementById('custom_fields');

aiToggle.addEventListener('change', () => {
    if (aiToggle.checked) {
        aiSection.style.display = 'block';
        confetti({ spread: 80, origin: { y: 0.6 } });
    } else {
        aiSection.style.display = 'none';
        customFields.style.display = 'none';
    }
});

householdSelect.addEventListener('change', () => {
    if (householdSelect.value === 'personalizat') {
        customFields.style.display = 'block';
    } else {
        customFields.style.display = 'none';
    }
});
</script>

<?php include(__DIR__ . '/../includes/footer.php'); ?>
