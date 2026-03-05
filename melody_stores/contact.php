<?php
include 'includes/header.php';
?>

<style>
    .contact-wrapper {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 4rem;
        margin-top: -6rem;
        position: relative;
        z-index: 10;
    }

    .form-card {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        padding: 4rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .info-column {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .info-tile {
        background: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 2rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .info-tile:hover {
        background: rgba(30, 41, 59, 0.6);
        border-color: var(--primary);
        transform: translateX(10px);
    }

    .info-icon {
        width: 60px;
        height: 60px;
        background: rgba(245, 158, 11, 0.1);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary);
    }

    .contact-input-group {
        margin-bottom: 2rem;
        position: relative;
    }

    .contact-input {
        width: 100%;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        color: white;
        font-size: 1rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .contact-input:focus {
        border-color: var(--primary);
        background: rgba(15, 23, 42, 0.8);
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }

    .contact-label {
        display: block;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .social-compact {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .social-icon-btn {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        transition: all 0.3s ease;
    }

    .social-icon-btn:hover {
        color: var(--primary);
        background: rgba(245, 158, 11, 0.1);
        border-color: var(--primary);
        transform: translateY(-3px);
    }

    @media (max-width: 968px) {
        .contact-wrapper {
            grid-template-columns: 1fr;
            margin-top: 2rem;
            gap: 2rem;
        }
        .form-card { padding: 2rem; }
    }
</style>

<div class="container mb-4">
    <!-- Immersive Hero -->
    <div style="background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)), url('assets/images/contact_bg.png'); background-size: cover; background-position: center; border-radius: 30px; padding: 12rem 2rem; text-align: center; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 50% 50%, rgba(245, 158, 11, 0.1) 0%, transparent 60%);"></div>
        <div style="position: relative; z-index: 2;">
            <span style="color: var(--primary); font-weight: 600; text-transform: uppercase; letter-spacing: 2px; font-size: 0.9rem; display: block; margin-bottom: 1rem;">Connect with us</span>
            <h1 style="font-size: 5rem; color: white; margin-bottom: 1.5rem; text-shadow: 0 10px 20px rgba(0,0,0,0.5); letter-spacing: -2px;">Let's Create <span style="color: var(--primary);">Harmony</span></h1>
            <p style="color: rgba(255,255,255,0.6); font-size: 1.3rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">Whether it's a question about an instrument or a custom build, our specialists are here to guide your journey.</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="contact-wrapper">
        <!-- Form Column -->
        <div class="form-card">
            <h2 style="font-size: 2.25rem; margin-bottom: 0.5rem; color: white;">Send a message</h2>
            <p style="color: var(--text-muted); margin-bottom: 3rem;">We typically respond within 24 business hours.</p>
            
            <form id="contactForm">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div class="contact-input-group">
                        <label class="contact-label">First Name</label>
                        <input type="text" class="contact-input" placeholder="John" required>
                    </div>
                    <div class="contact-input-group">
                        <label class="contact-label">Last Name</label>
                        <input type="text" class="contact-input" placeholder="Doe" required>
                    </div>
                </div>
                
                <div class="contact-input-group">
                    <label class="contact-label">Email Address</label>
                    <input type="email" class="contact-input" placeholder="john@example.com" required>
                </div>

                <div class="contact-input-group">
                    <label class="contact-label">Subject</label>
                    <select class="contact-input" style="appearance: none;">
                        <option>Product Inquiry</option>
                        <option>Order Support</option>
                        <option>Partnership</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="contact-input-group">
                    <label class="contact-label">Message</label>
                    <textarea class="contact-input" rows="5" placeholder="How can we help you?" required style="resize: none;"></textarea>
                </div>

                <button type="submit" class="btn" style="width: 100%; padding: 1.25rem; font-size: 1.1rem; border-radius: 12px; margin-top: 1rem;">
                    Send Message <i class="fas fa-paper-plane" style="margin-left: 0.75rem;"></i>
                </button>
            </form>
        </div>

        <!-- Info Column -->
        <div class="info-column">
            <div class="info-tile">
                <div class="info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <h4 style="margin: 0; color: white; font-size: 1.1rem;">Our Studio</h4>
                    <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.95rem;">1st Lane, London</p>
                </div>
            </div>

            <div class="info-tile">
                <div class="info-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div>
                    <h4 style="margin: 0; color: white; font-size: 1.1rem;">Direct Line</h4>
                    <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.95rem;">+94 11 234 5678</p>
                </div>
            </div>

            <div class="info-tile">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h4 style="margin: 0; color: white; font-size: 1.1rem;">Email Support</h4>
                    <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.95rem;">melodymasters@gmail.com</p>
                </div>
            </div

            <div class="card" style="margin-top: 1rem; border: 1px solid rgba(245, 158, 11, 0.1); background: linear-gradient(135deg, rgba(30, 41, 59, 0.5), rgba(15, 23, 42, 0.8));">
                <h3 style="font-size: 1.25rem; margin-bottom: 1rem;">Connect Socially</h3>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.5rem;">Join our community of 50k+ musicians and stay updated with new collections.</p>
                <div class="social-compact">
                    <a href="#" class="social-icon-btn"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon-btn"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon-btn"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Operating Hours -->
            <div style="padding: 1.5rem; border-radius: 20px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                <h4 style="color: white; margin-bottom: 1rem; font-size: 1rem;">Operating Hours</h4>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                    <span>Mon - Fri</span>
                    <span style="color: white;">9:00 AM - 6:00 PM</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text-muted);">
                    <span>Saturday</span>
                    <span style="color: white;">10:00 AM - 4:00 PM</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('button');
        const originalContent = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Sending...';
        btn.style.opacity = '0.7';
        btn.disabled = true;

        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
            btn.style.background = '#10B981';
            btn.style.opacity = '1';
            this.reset();
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = 'var(--primary)';
                btn.disabled = false;
            }, 3000);
        }, 1500);
    });
</script>

<?php
include 'includes/footer.php';
?>
