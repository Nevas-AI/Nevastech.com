<?php
/**
 * includes/footer.php
 * Global Footer — included on every page via: <?php include 'includes/footer.php'; ?>
 */
?>

<!-- ══════════════════════════════════════════════
     GLOBAL FOOTER
══════════════════════════════════════════════ -->
<footer class="footer-bg">
  <div class="max-w-7xl mx-auto px-6 py-16">

    <!-- 4-Column Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

      <!-- Column 1: Brand -->
      <div>
        <img src="/assets/images/logo.png" alt="Nevas Technologies Logo" style="filter:brightness(0) invert(1);width:180px;margin-bottom:20px"/>

        <p style="color:#93AABF;font-size:0.875rem;line-height:1.7;margin-bottom:20px">
          Your trusted Microsoft Dynamics 365 partner. Transforming businesses through intelligent ERP solutions.
        </p>

        <!-- Social Icons -->
        <div style="display:flex;gap:14px">
          <a href="#" class="social-icon" aria-label="LinkedIn" target="_blank" rel="noopener">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
              <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
              <circle cx="4" cy="4" r="2"/>
            </svg>
          </a>
          <a href="#" class="social-icon" aria-label="Twitter / X" target="_blank" rel="noopener">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
              <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
            </svg>
          </a>
          <a href="#" class="social-icon" aria-label="YouTube" target="_blank" rel="noopener">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
              <path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20.06 12 20.06 12 20.06s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/>
              <polygon points="9.75,15.02 15.5,12 9.75,8.98 9.75,15.02" fill="#0D1B2A"/>
            </svg>
          </a>
        </div>
      </div>

      <!-- Column 2: Solutions -->
      <div>
        <h4 style="color:#fff;font-weight:700;font-size:0.875rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:16px">
          Solutions
        </h4>
        <a href="index.php#solutions" class="footer-link">Business Central</a>
        <a href="index.php#solutions" class="footer-link">Dynamics 365 Finance</a>
        <a href="index.php#solutions" class="footer-link">Supply Chain Management</a>
        <a href="index.php#solutions" class="footer-link">Cloud ERP Migration</a>
        <a href="index.php#solutions" class="footer-link">ERP Readiness Assessment</a>
      </div>

      <!-- Column 3: Company -->
      <div>
        <h4 style="color:#fff;font-weight:700;font-size:0.875rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:16px">
          Company
        </h4>
        <a href="about.php"              class="footer-link">About Us</a>
        <a href="blog.php"               class="footer-link">Blog</a>
        <a href="index.php#testimonials" class="footer-link">Case Studies</a>
        <a href="contact.php"      class="footer-link">Contact</a>
        <a href="partnerships.php"       class="footer-link">Partnerships</a>
      </div>

      <!-- Column 4: Contact + Newsletter -->
      <div>
        <h4 style="color:#fff;font-weight:700;font-size:0.875rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:16px">
          Contact Us
        </h4>

        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:24px">
          <!-- Email -->
          <div style="display:flex;align-items:center;gap:10px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#93AABF" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            <a href="mailto:info@nevastech.com" class="footer-link" style="margin:0">
              info@nevastech.com
            </a>
          </div>
          <!-- Phone -->
          <div style="display:flex;align-items:center;gap:10px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#93AABF" stroke-width="2">
              <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 13.6a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2.84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 10a16 16 0 006 6l.38-.38a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 17.92v-.01z"/>
            </svg>
            <span style="color:#93AABF;font-size:0.875rem">+91 98840 42931</span>
          </div>
          <!-- Location -->
          <div style="display:flex;align-items:center;gap:10px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#93AABF" stroke-width="2">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <span style="color:#93AABF;font-size:0.875rem">Global Offices</span>
          </div>
        </div>

        <!-- Newsletter -->
        <div>
          <div style="font-size:0.8rem;color:#93AABF;margin-bottom:10px;font-weight:500">
            Subscribe to our newsletter
          </div>
          <div style="display:flex">
            <input type="email" id="newsletter-email" placeholder="Your email" class="newsletter-input"/>
            <button class="newsletter-btn" onclick="handleNewsletterSignup()" type="button">
              <svg fill="#ffffff" width="20px" height="20px" viewBox="0 0 1024 1024" t="1569683742680" class="icon" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="14019" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><defs><style type="text/css"></style></defs><path d="M931.4 498.9L94.9 79.5c-3.4-1.7-7.3-2.1-11-1.2-8.5 2.1-13.8 10.7-11.7 19.3l86.2 352.2c1.3 5.3 5.2 9.6 10.4 11.3l147.7 50.7-147.6 50.7c-5.2 1.8-9.1 6-10.3 11.3L72.2 926.5c-0.9 3.7-0.5 7.6 1.2 10.9 3.9 7.9 13.5 11.1 21.5 7.2l836.5-417c3.1-1.5 5.6-4.1 7.2-7.1 3.9-8 0.7-17.6-7.2-21.6zM170.8 826.3l50.3-205.6 295.2-101.3c2.3-0.8 4.2-2.6 5-5 1.4-4.2-0.8-8.7-5-10.2L221.1 403 171 198.2l628 314.9-628.2 313.2z" p-id="14020"></path></g></svg>
            </button>
          </div>
        </div>
      </div>

    </div><!-- /grid -->

    <!-- Bottom Bar -->
    <div style="border-top:1px solid #1E3A5F;padding-top:24px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px">
      <p style="color:#93AABF;font-size:0.8rem">
        &copy; <?= date('Y') ?> Nevas Technologies. All rights reserved.
      </p>
      <div style="display:flex;gap:20px">
        <a href="privacy.php" class="footer-link" style="margin:0;display:inline">Privacy Policy</a>
        <a href="terms.php"   class="footer-link" style="margin:0;display:inline">Terms of Service</a>
      </div>
    </div>

  </div><!-- /container -->
</footer>
