<?php
/**
 * includes/navbar.php
 * Global Navbar — included on every page via: <?php include 'includes/navbar.php'; ?>
 * Requires: assets/css/style.css + assets/js/script.js loaded on the page.
 */
?>

<!-- ══════════════════════════════════════════════
     GLOBAL NAVBAR
══════════════════════════════════════════════ -->
<nav id="navbar" class="transparent">
  <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">

    <!-- Logo — two versions, toggled by scroll state -->
    <a href="/index.php" class="nav-logo-wrap flex items-center gap-2 z-10" style="position:relative">

      <!-- Dark logo: visible on white scrolled navbar -->
      <img id="logo-dark" src="/assets/images/logo.png" alt="Nevas Technologies"
        style="height:40px;object-fit:contain;transition:opacity 0.35s ease,transform 0.35s ease;position:relative;"
        onerror="this.style.display='none'" />

      <!-- Light logo: visible on transparent dark hero navbar -->
      <!-- Uses CSS filter to turn the logo white. Replace with a real white logo file if available. -->
      <img id="logo-light" src="/assets/images/logo.png" alt="Nevas Technologies"
        style="height:40px;object-fit:contain;position:absolute;left:0;top:50%;transform:translateY(-50%);transition:opacity 0.35s ease;filter:brightness(0) invert(1);"
        onerror="this.style.display='none'" />

      <!-- Fallback text logo (shows only if both images fail) -->
      <div class="logo-text-fallback" style="display:none;align-items:center;gap:8px">
        <div
          style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#1891FF,#0066CC);display:flex;align-items:center;justify-content:center">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#fff" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </div>
        <span class="logo-text-name" style="font-weight:800;font-size:1.1rem;color:#0D1B2A">
          Nevas <span style="color:#1891FF">Technologies</span>
        </span>
      </div>

    </a>

    <!-- Desktop Navigation Links -->
    <div class="hidden lg:flex items-center gap-1">

      <a href="/index.php#home" class="nav-link">Home</a>

      <!-- ═══════════════════════════════════════
           MEGA MENU: Solutions
      ═══════════════════════════════════════ -->
      <div class="dropdown-wrapper">
        <button class="nav-link" type="button" aria-haspopup="true">
          Solutions
          <svg class="chevron-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
  
        <div class="mega-menu" role="menu">
          <div class="mega-inner">

            <div class="mega-left">
              <div class="mega-left-title">Solutions</div>
              <p class="mega-left-desc">Microsoft Dynamics 365 ERP solutions purpose-built for your industry — from
                Finance to Supply Chain to full cloud transformation.</p>
              <a href="/index.php#solutions" class="mega-learn-more">
                Explore All
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </a>
            </div>

            <div class="mega-right">

              <div class="mega-section-head">ERP Platforms</div>

              <a href="/solutions/dynamics-365-suite.php" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Dynamics365-Suite.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">Dynamics 365 Suite</div>
                  <div class="mega-item-sub">All-in-one ERP for SMBs</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Business-Central.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Business Central</div>
                  <div class="mega-item-sub">All-in-one ERP for SMBs</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Finance.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Finance</div>
                  <div class="mega-item-sub">Enterprise financial management</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Supply-Chain.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Sales</div>
                  <div class="mega-item-sub">End-to-end sales management</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Supply-Chain.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Supply Chain</div>
                  <div class="mega-item-sub">End-to-end supply visibility</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Customer-Engagement.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Customer Engagement</div>
                  <div class="mega-item-sub">End-to-end customer engagement</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Field-Service.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Field Service</div>
                  <div class="mega-item-sub">End-to-end field service management</div>
                </div>
              </a>

              <a href="/index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <img src="/assets/images/icons/Marketing.svg" alt="">
                </div>
                <div>
                  <div class="mega-item-label">D365 Marketing</div>
                  <div class="mega-item-sub">End-to-end marketing automation</div>
                </div>
              </a>

            </div>
          </div>
        </div>
      </div>

      <!-- ═══════════════════════════════════════
           MEGA MENU: Services
      ═══════════════════════════════════════ -->
      <!-- <div class="dropdown-wrapper">
        <button class="nav-link" type="button" aria-haspopup="true">
          Services
          <svg class="chevron-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>

        <div class="mega-menu" role="menu">
          <div class="mega-inner">

            <div class="mega-left">
              <div class="mega-left-title">Services</div>
              <p class="mega-left-desc">From ERP readiness assessment to go-live and beyond — Nevas delivers end-to-end
                Microsoft Dynamics 365 expertise at every stage of your journey.</p>
              <a href="index.php#solutions" class="mega-learn-more">
                View All Services
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </a>
            </div>

            <div class="mega-right">

              <div class="mega-section-head">Implementation</div>

              <a href="index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">ERP Readiness Assessment</div>
                  <div class="mega-item-sub">Free gap analysis & roadmap</div>
                </div>
              </a>

              <a href="index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Implementation & Consulting</div>
                  <div class="mega-item-sub">Rapid structured deployment</div>
                </div>
              </a>

              <a href="index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="16 18 22 12 16 6" />
                    <polyline points="8 6 2 12 8 18" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Custom Development</div>
                  <div class="mega-item-sub">Tailored extensions & integrations</div>
                </div>
              </a>

              <div class="mega-section-head">Ongoing Support</div>

              <a href="index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Support & Managed Services</div>
                  <div class="mega-item-sub">24/7 expert helpdesk</div>
                </div>
              </a>

              <a href="index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Training & Adoption</div>
                  <div class="mega-item-sub">Team enablement programs</div>
                </div>
              </a>

              <a href="index.php#solutions" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                    <polyline points="22,6 12,13 2,6" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">System Integration</div>
                  <div class="mega-item-sub">Connect your entire ecosystem</div>
                </div>
              </a>

            </div>
          </div>
        </div>
      </div> -->

      <!-- <a href="blog.php" class="nav-link">Blog</a> -->

      <!-- ═══════════════════════════════════════
           MEGA MENU: Company
      ═══════════════════════════════════════ -->
      <div class="dropdown-wrapper">
        <button class="nav-link" type="button" aria-haspopup="true">
          Company
          <svg class="chevron-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>

        <div class="mega-menu" role="menu">
          <div class="mega-inner">

            <!-- Left Panel -->
            <div class="mega-left">
              <div class="mega-left-title">Why Nevas?</div>
              <p class="mega-left-desc">20+ years of Microsoft ERP expertise, 200+ successful implementations, and a
                team of certified consultants dedicated to your transformation.</p>
              <a href="/about.php" class="mega-learn-more">
                Our Story
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </a>
            </div>

            <!-- Right Grid (2 cols for fewer items) -->
            <div class="mega-right" style="grid-template-columns:repeat(2,1fr)">

              <div class="mega-section-head">About</div>

              <a href="/about.php" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">About Nevas</div>
                  <div class="mega-item-sub">Our mission & values</div>
                </div>
              </a>

              <!-- <a href="careers.php" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 7h18" />
                    <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                    <rect x="3" y="7" width="18" height="13" rx="2" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Careers</div>
                  <div class="mega-item-sub">Join our growing team</div>
                </div>
              </a> -->


              <!-- <div class="mega-section-head">Resources</div>

              <a href="index.php#testimonials" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Case Studies</div>
                  <div class="mega-item-sub">Client success stories</div>
                </div>
              </a>

              <a href="partnerships.php" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Partnerships</div>
                  <div class="mega-item-sub">Microsoft Gold Partner</div>
                </div>
              </a>

              <a href="blog.php" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Blog & Insights</div>
                  <div class="mega-item-sub">ERP tips & industry news</div>
                </div>
              </a> -->

              <a href="/contact.php" class="mega-item" role="menuitem">
                <div class="mega-item-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path
                      d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.58 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.54a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                  </svg>
                </div>
                <div>
                  <div class="mega-item-label">Contact Us</div>
                  <div class="mega-item-sub">Book a free consultation</div>
                </div>
              </a>

            </div><!-- /mega-right -->
          </div><!-- /mega-inner -->
        </div><!-- /mega-menu -->
      </div>

    </div><!-- /desktop nav -->


    <!-- CTA Button + Hamburger -->
    <div class="flex items-center gap-4">
      <a href="/contact.php" class="hidden lg:inline-flex btn-primary text-sm" style="padding:10px 22px">
        +91 98840 42931
        <!-- <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M5 12h14M12 5l7 7-7 7" />
        </svg> -->
      </a>
      <button id="hamburger-btn" class="hamburger lg:hidden" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div><!-- /container -->
</nav>

<!-- ══════════════════════════════════════════════
     MOBILE DRAWER
══════════════════════════════════════════════ -->
<div id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile navigation" aria-hidden="true">

  <div style="margin-bottom:32px">
    <div style="font-weight:800;font-size:1.25rem;color:#0D1B2A">
      Nevas <span style="color:#1891FF">Technologies</span>
    </div>
    <div style="font-size:0.8rem;color:#4A5568;margin-top:4px">Microsoft Dynamics 365 Partner</div>
  </div>

  <div class="mobile-nav-item">
    <a href="/index.php#home" class="mobile-nav-link" onclick="closeMobileMenu()">Home</a>
  </div>

  <div class="mobile-nav-item">
    <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-solutions')">
      Solutions
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M6 9l6 6 6-6" />
      </svg>
    </button>
    <div class="mobile-dropdown" id="mob-solutions">
      <a href="/solutions/dynamics-365-suite.php" onclick="closeMobileMenu()">Dynamics 365 Suite</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Dynamics 365 Business Central</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Dynamics 365 Finance</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Dynamics 365 Supply Chain</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Cloud ERP Migration</a>
    </div>
  </div>

  <div class="mobile-nav-item">
    <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-services')">
      Services
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M6 9l6 6 6-6" />
      </svg>
    </button>
    <div class="mobile-dropdown" id="mob-services">
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Implementation &amp; Consulting</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Support &amp; Managed Services</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">ERP Readiness Assessment</a>
      <a href="/index.php#solutions" onclick="closeMobileMenu()">Training &amp; Adoption</a>
    </div>
  </div>

  <div class="mobile-nav-item">
    <a href="/blog.php" class="mobile-nav-link" onclick="closeMobileMenu()">Blog</a>
  </div>

  <div class="mobile-nav-item">
    <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-company')">
      Company
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M6 9l6 6 6-6" />
      </svg>
    </button>
    <div class="mobile-dropdown" id="mob-company">
      <a href="/about.php" onclick="closeMobileMenu()">About Us</a>
      <a href="/team.php" onclick="closeMobileMenu()">Our Team</a>
      <a href="/index.php#testimonials" onclick="closeMobileMenu()">Case Studies</a>
      <a href="/partnerships.php" onclick="closeMobileMenu()">Partnerships</a>
    </div>
  </div>

  <div style="margin-top:32px">
    <a href="/contact.php" onclick="closeMobileMenu()" class="btn-primary"
      style="width:100%;justify-content:center">
      +91 98840 42931
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M5 12h14M12 5l7 7-7 7" />
      </svg>
    </a>
  </div>

</div><!-- /mobile-drawer -->
