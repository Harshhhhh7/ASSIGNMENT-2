<?php
$pageTitle = 'Help & FAQs | PerkPoint Rewards';
require_once __DIR__ . '/../app/includes/header.php';
?>
<section class="faq-hero py-5">
    <div class="container">
        <span class="section-eyebrow">PERKPOINT SUPPORT</span>
        <h1 class="display-5 fw-bold mt-2">A little help goes a long way.</h1>
        <p class="lead text-secondary">Quick answers about earning points and claiming rewards.</p>
        <div class="row g-4 mt-3">
            <div class="col-lg-8">
                <div class="accordion perk-faq" id="faqList">
                    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">How do I earn points?</button></h2><div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqList"><div class="accordion-body">Create a customer account, sign in, and enter the unused reward code printed inside an eligible product package. Points are added after the code is successfully validated.</div></div></div>
                    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">Why does my code show as already used?</button></h2><div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">Each reward code can be redeemed only once. Check that you entered the code correctly. If you believe this is a mistake, contact the program administrator with the product and code details.</div></div></div>
                    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">How can I redeem my points?</button></h2><div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">Open the Rewards section after signing in, choose an available reward, and confirm the redemption if your points balance is sufficient. A voucher is generated for a successful redemption.</div></div></div>
                    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">Where can I see my points activity?</button></h2><div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">Your customer dashboard displays your current points balance. Use Points History and Redemption History to review past activity.</div></div></div>
                    <div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5">Does a valid code confirm my retail purchase?</button></h2><div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqList"><div class="accordion-body">No. A valid code confirms possession of a genuine package code; it does not independently verify the retail purchase.</div></div></div>
                </div>
            </div>
            <div class="col-lg-4"><div class="faq-side-card h-100"><div class="faq-side-icon">✦</div><h3>Still need help?</h3><p class="text-secondary">For account or code-related issues, contact the administrator of your loyalty program.</p><a class="btn btn-primary w-100" href="<?= e(url('customer/login.php')) ?>">Go to Customer Login</a></div></div>
        </div>
    </div>
</section>

