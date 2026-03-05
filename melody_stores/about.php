<?php
include 'includes/header.php';
?>

<section class="about-hero" style="background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('assets/images/hero.png'); background-size: cover; background-position: center; padding: 10rem 0; text-align: center; border-radius: 12px; margin-bottom: 4rem;">
    <div class="container">
        <h1 style="font-size: 4rem; color: white; margin-bottom: 1rem; text-shadow: 0 4px 6px rgba(0,0,0,0.3);">Our Symphony of Excellence</h1>
        <p style="font-size: 1.5rem; color: var(--text-muted); max-width: 800px; margin: 0 auto; line-height: 1.6;">Where every instrument tells a story and every musician finds their voice.</p>
    </div>
</section>

<section class="container mb-2">
    <div class="grid grid-cols-2">
        <div class="card" style="display: flex; flex-direction: column; justify-content: center; padding: 2rem;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Our Story</h2>
            <p style="margin-bottom: 1rem; color: var(--text-muted); line-height: 1.8;">Founded in 2026, Melody Masters was born from a simple yet profound passion: to connect every person with the perfect instrument. What started as a small boutique in a coastal town has grown into a premier destination for musicians worldwide.</p>
            <p style="color: var(--text-muted); line-height: 1.8;">We believe that quality instruments should be accessible to everyone, from the first-time student to the seasoned professional. Our curated collection is a testament to our commitment to craftsmanship and tonal excellence.</p>
        </div>
        <div style="background: var(--bg-card); border-radius: 12px; overflow: hidden; position: relative; min-height: 300px;">
            <img src="assets/images/hero.png" alt="Our Store" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);">
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom right, transparent, rgba(245, 158, 11, 0.2));"></div>
        </div>
    </div>
</section>

<section class="container mt-2 mb-2">
    <div class="card text-center" style="padding: 4rem 2rem; background: linear-gradient(135deg, var(--bg-card), #1e293b);">
        <h2 style="font-size: 2.5rem; margin-bottom: 2rem;">Our Mission</h2>
        <p style="font-size: 1.25rem; color: var(--text-muted); max-width: 900px; margin: 0 auto; line-height: 1.8;">"To inspire and empower the world through music by providing exceptional instruments, expert guidance, and a community built on shared artistic passion."</p>
    </div>
</section>

<section class="container mt-2 mb-2">
    <h2 class="text-center" style="margin-bottom: 3rem;">Why Choose Melody Masters?</h2>
    <div class="grid grid-cols-3">
        <div class="card text-center">
            <div style="font-size: 3rem; margin-bottom: 1.5rem;">🎸</div>
            <h3>Expert Selection</h3>
            <p style="color: var(--text-muted);">Each instrument in our collection is handpicked and professionally set up by our master luthiers.</p>
        </div>
        <div class="card text-center">
            <div style="font-size: 3rem; margin-bottom: 1.5rem;">🎹</div>
            <h3>Premium Support</h3>
            <p style="color: var(--text-muted);">Our team of professional musicians is always ready to guide you towards your ideal sound profile.</p>
        </div>
        <div class="card text-center">
            <div style="font-size: 3rem; margin-bottom: 1.5rem;">🎻</div>
            <h3>Global Community</h3>
            <p style="color: var(--text-muted);">Join a worldwide network of artists and enthusiasts who trust Melody Masters for their musical journey.</p>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
