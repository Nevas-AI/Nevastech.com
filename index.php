<?php
/**
 * index.php — Nevas Technologies Homepage
 * CSS  → assets/css/style.css
 * JS   → assets/js/script.js
 * Nav  → includes/navbar.php
 * Foot → includes/footer.php
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nevas Technologies — Microsoft Dynamics 365 Partner | ERP Implementation &amp; Consulting</title>
  <meta name="description"
    content="Nevas Technologies is your trusted Microsoft Dynamics 365 partner with 20+ years of ERP expertise. We help 200+ businesses worldwide with Dynamics 365 Business Central, Finance &amp; Supply Chain Management." />
  <meta name="keywords"
    content="Microsoft Dynamics 365, ERP Partner, Business Central, Finance, Supply Chain, Cloud ERP Migration, ERP Consulting" />
  <meta property="og:title" content="Nevas Technologies — Microsoft Dynamics 365 Partner" />
  <meta property="og:description"
    content="20+ years of ERP expertise helping 200+ businesses worldwide streamline operations with Dynamics 365." />
  <meta property="og:type" content="website" />

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet" />

  <!-- Tailwind CSS (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1891FF',
            'primary-dark': '#0066CC',
            'primary-light': '#E8F4FF',
            'surface': '#F8FBFF',
            'text-primary': '#0D1B2A',
            'text-secondary': '#4A5568',
            'border-color': '#E2EDF8',
            'success': '#22C55E'
          },
          fontFamily: { sans: ['Inter', 'sans-serif'] }
        }
      }
    }
  </script>

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

  <?php include 'includes/navbar.php'; ?>

  <!-- ══════════════════════════════════════════════
     SECTION 2 — HERO (Dark + Aurora)
══════════════════════════════════════════════ -->
  <section class="hero-section" id="home">

    <!-- Aurora canvas layer (JS-animated fluid glow) -->
    <canvas id="aurora-canvas"></canvas>

    <!-- CSS Aurora colour bands -->
    <div class="aurora-band aurora-1"></div>
    <div class="aurora-band aurora-2"></div>
    <div class="aurora-band aurora-3"></div>
    <div class="aurora-band aurora-4"></div>
    <div class="aurora-band aurora-5"></div>

    <!-- Keep blobs in DOM (hidden by CSS, harmless) -->
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-5 gap-10 lg:gap-16 items-center py-10 md:py-14 lg:py-16">

        <!-- Left: Content (60%) -->
        <div class="lg:col-span-3 hero-left text-center lg:text-left">

          <!-- Eyebrow badge -->
          <!-- <div class="sm:inline-flex sm:flex-row flex flex-col items-center gap-2 mb-6">
          <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 16px;background:rgba(24,145,255,0.2);border:1px solid rgba(24,145,255,0.4);border-radius:100px;font-size:0.8rem;color:#60C3FF;font-weight:600;backdrop-filter:blur(8px)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Microsoft Dynamics 365 Partner
          </span>
          <div class="flex items-center gap-2">
            <span class="relative flex h-2 w-2">
              <span class="ping-dot absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span>
            </span>
            <span style="font-size:0.75rem;color:#4ADE80;font-weight:600">Active Partner</span>
          </div>
        </div> -->

          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-white mb-6 tracking-tight">
            Your Trusted Microsoft Dynamics 365 Partner —<br />
            <span
              style="background:linear-gradient(135deg,#60C3FF,#1891FF,#818CF8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">
              From Implementation to Transformation
            </span>
          </h1>


          <p style="font-size:1.1rem;color:rgba(255,255,255,0.68);line-height:1.7;margin-bottom:32px;max-width:580px">
            20+ years of ERP expertise helping <strong style="color:rgba(255,255,255,0.9)">200+ businesses
              worldwide</strong> streamline operations
            with Dynamics 365 Business Central, Finance &amp; Supply Chain Management.
          </p>

          <!-- CTA Row -->
          <div class="hero-cta-row flex flex-wrap gap-4 mb-8">
            <a href="#contact" class="btn-primary" style="box-shadow:0 0 32px rgba(24,145,255,0.45)">
              Schedule a Free Consultation
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </a>
            <a href="#solutions" class="btn-outline-white">Explore Our Solutions</a>
          </div>

          <!-- Trust micro-bar -->
          <div class="trust-micro-bar flex flex-wrap items-center gap-x-4 gap-y-2">
            <div class="flex items-center gap-2">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.5">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span style="font-size:0.85rem;color:rgba(255,255,255,0.65);font-weight:500">200+ Clients</span>
            </div>
            <span style="color:rgba(255,255,255,0.2)">·</span>
            <div class="flex items-center gap-2">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.5">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span style="font-size:0.85rem;color:rgba(255,255,255,0.65);font-weight:500">20+ Years Experience</span>
            </div>
            
            <span style="color:rgba(255,255,255,0.2)">·</span>
            <div class="flex items-center gap-2">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2.5">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span style="font-size:0.85rem;color:rgba(255,255,255,0.65);font-weight:500">Microsoft Certified</span>
            </div>
          </div>
        </div>

        <!-- Right: Dashboard Visual (40%) -->
        <div class="lg:col-span-2 hero-right w-[550px] flex justify-center lg:justify-end">
          <img src="assets/images/hero-1.png" alt="Dashboard Preview" class="w-full mr-[50px] mb-[50px]">

          <!-- Back card (supply chain flow) — dark glass -->
          <!-- <div class="float-card-back max-sm:hidden" style="position:absolute;top:-100px;right:-20px;width:260px;background:rgba(15,25,50,0.75);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:18px;box-shadow:0 8px 40px rgba(0,0,0,0.4);transform:rotate(-3deg);z-index:0">
            <div style="font-size:0.7rem;font-weight:700;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:12px">Supply Chain Flow</div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:6px">
              <div style="text-align:center">
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(24,145,255,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 4px">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60C3FF" stroke-width="2">
                    <rect x="2" y="7" width="9" height="14" rx="2"/><path d="M11 15h4l4-4-4-4h-4"/>
                  </svg>
                </div>
                <div style="font-size:0.65rem;color:rgba(255,255,255,0.5);font-weight:500">Source</div>
              </div>
              <div style="flex:1;height:2px;background:linear-gradient(90deg,#1891FF,#60C3FF);border-radius:1px;position:relative">
                <div style="position:absolute;top:-3px;right:0;width:8px;height:8px;background:#60C3FF;border-radius:50%"></div>
              </div>
              <div style="text-align:center">
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(24,145,255,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 4px">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60C3FF" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
                  </svg>
                </div>
                <div style="font-size:0.65rem;color:rgba(255,255,255,0.5);font-weight:500">Distribute</div>
              </div>
              <div style="flex:1;height:2px;background:linear-gradient(90deg,#60C3FF,#1891FF);border-radius:1px"></div>
              <div style="text-align:center">
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(74,222,128,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 4px">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="2">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <div style="font-size:0.65rem;color:rgba(255,255,255,0.5);font-weight:500">Deliver</div>
              </div>
            </div>
          </div> -->

          <!-- Main dashboard card — dark glass -->
          <!-- <div class="float-card" style="position:relative;z-index:1;background:rgba(10,18,40,0.82);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:24px;box-shadow:0 24px 64px rgba(0,0,0,0.5),0 0 0 1px rgba(24,145,255,0.15)">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
              <div>
                <div style="font-size:0.7rem;font-weight:700;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:0.1em">ERP Dashboard</div>
                <div style="font-size:0.8rem;color:#fff;font-weight:600;margin-top:2px">Q2 2024 Overview</div>
              </div>
              <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#1891FF,#0066CC);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(24,145,255,0.5)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5">
                  <path d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
                </svg>
              </div>
            </div>
            <!-- KPIs -->
          <!-- <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px">
              <div style="background:rgba(255,255,255,0.06);border-radius:12px;padding:12px;border:1px solid rgba(255,255,255,0.08)">
                <div style="font-size:0.7rem;color:rgba(255,255,255,0.45);font-weight:500;margin-bottom:4px">Revenue</div>
                <div style="font-size:1.3rem;font-weight:800;color:#fff">$4.2M</div>
                <div style="font-size:0.7rem;color:#4ADE80;font-weight:600;display:flex;align-items:center;gap:2px">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 15l-6-6-6 6"/></svg>
                  +23% YoY
                </div>
              </div>
              <div style="background:rgba(255,255,255,0.06);border-radius:12px;padding:12px;border:1px solid rgba(255,255,255,0.08)">
                <div style="font-size:0.7rem;color:rgba(255,255,255,0.45);font-weight:500;margin-bottom:4px">Orders</div>
                <div style="font-size:1.3rem;font-weight:800;color:#fff">1,847</div>
                <div style="font-size:0.7rem;color:#4ADE80;font-weight:600;display:flex;align-items:center;gap:2px">
                  <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 15l-6-6-6 6"/></svg>
                  +18% vs Q1
                </div>
              </div>
            </div> -->
          <!-- Mini Chart -->
          <!-- <div style="margin-bottom:18px">
              <div style="font-size:0.7rem;color:rgba(255,255,255,0.45);font-weight:600;margin-bottom:8px">Financial Performance</div>
              <div style="display:flex;align-items:flex-end;gap:6px;height:56px">
                <div style="flex:1;background:linear-gradient(to top,#1891FF,#60C3FF);border-radius:4px 4px 0 0;height:45%;opacity:0.5"></div>
                <div style="flex:1;background:linear-gradient(to top,#1891FF,#60C3FF);border-radius:4px 4px 0 0;height:60%;opacity:0.6"></div>
                <div style="flex:1;background:linear-gradient(to top,#1891FF,#60C3FF);border-radius:4px 4px 0 0;height:50%;opacity:0.5"></div>
                <div style="flex:1;background:linear-gradient(to top,#1891FF,#60C3FF);border-radius:4px 4px 0 0;height:75%;opacity:0.75"></div>
                <div style="flex:1;background:linear-gradient(to top,#1891FF,#60C3FF);border-radius:4px 4px 0 0;height:65%;opacity:0.65"></div>
                <div style="flex:1;background:linear-gradient(to top,#60C3FF,#1891FF);border-radius:4px 4px 0 0;height:90%"></div>
              </div>
            </div> -->
          <!-- Progress Bars -->
          <!-- <div style="display:flex;flex-direction:column;gap:10px">
              <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                  <span style="font-size:0.7rem;color:rgba(255,255,255,0.45);font-weight:500">Inventory Accuracy</span>
                  <span style="font-size:0.7rem;color:#60C3FF;font-weight:700">98%</span>
                </div>
                <div style="height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden">
                  <div style="height:100%;width:98%;background:linear-gradient(90deg,#1891FF,#60C3FF);border-radius:3px"></div>
                </div>
              </div>
              <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                  <span style="font-size:0.7rem;color:rgba(255,255,255,0.45);font-weight:500">On-Time Delivery</span>
                  <span style="font-size:0.7rem;color:#4ADE80;font-weight:700">94%</span>
                </div>
                <div style="height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden">
                  <div style="height:100%;width:94%;background:linear-gradient(90deg,#22C55E,#4ADE80);border-radius:3px"></div>
                </div>
              </div>
              <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                  <span style="font-size:0.7rem;color:rgba(255,255,255,0.45);font-weight:500">Cost Reduction</span>
                  <span style="font-size:0.7rem;color:#FCD34D;font-weight:700">40%</span>
                </div>
                <div style="height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden">
                  <div style="height:100%;width:40%;background:linear-gradient(90deg,#F59E0B,#FCD34D);border-radius:3px"></div>
                </div>
              </div>
            </div> -->
          <!-- </div>  -->

          <!-- Floating badge -->
          <!-- <div class="max-sm:hidden" style="position:absolute;bottom:-16px;left:-20px;background:#1891FF;color:#fff;border-radius:12px;padding:10px 16px;box-shadow:0 8px 24px rgba(24,145,255,0.4);z-index:2;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
              <div style="font-size:0.65rem;opacity:0.8">Microsoft Certified</div>
              <div style="font-size:0.8rem;font-weight:700">Gold Partner</div>
            </div>
          </div> -->
        </div>
      </div>
    </div>
    </div>

    <!-- Scroll chevron -->
    <div class="scroll-chevron"
      style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);color:rgba(255,255,255,0.4);cursor:pointer"
      onclick="document.getElementById('stats-bar').scrollIntoView({behavior:'smooth'})">
      <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M6 9l6 6 6-6" />
      </svg>
    </div>

    <!-- ── Client Logo Strip ── -->
    <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(255,255,255,0.04);border-top:1px solid rgba(255,255,255,0.1);backdrop-filter:blur(10px);padding:24px 0;">
      <div class="max-w-7xl mx-auto px-6 text-center">

        <!-- Label -->
        <div style="margin-bottom:20px">
          <span style="font-size:0.8rem;font-weight:700;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:0.15em;">Trusted by Industry Leaders</span>
        </div>

        <!-- Logos Container -->
        <div style="display:flex;align-items:center;gap:64px;flex-wrap:wrap;justify-content:center">

          <!-- Logo 1 -->
          <img src="assets/images/client/Fujitsu.webp" alt="Client 1"
            style="height:64px;max-width:160px;object-fit:contain;">

          <!-- Logo 2 -->
          <img src="assets/images/client/Gama.webp" alt="Client 2"
            style="height:64px;max-width:160px;object-fit:contain;">

          <!-- Logo 3 -->
          <img src="assets/images/client/Innover.webp" alt="Client 3"
            style="height:64px;max-width:160px;object-fit:contain;">

          <!-- Logo 4 -->
          <img src="assets/images/client/Kobo.webp" alt="Client 4"
            style="height:64px;max-width:160px;object-fit:contain;">

          <!-- Logo 5 -->
          <img src="assets/images/client/Solera.webp" alt="Client 6"
            style="height:64px;max-width:120px;object-fit:contain;">

          <!-- Logo 6 -->
          <img src="assets/images/client/Swj-technology.webp" alt="Client 7"
            style="height:64px;max-width:120px;object-fit:contain;">

        </div>
      </div>
    </div>

  </section>




  <section id="pain-points" class="section-py" style="background:#fff">
  <section id="pain-points" class="section-py" style="background:#fff">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
 
        <!-- Left: Image Slider -->
        <div class="reveal-left order-2 lg:order-1 flex justify-center self-stretch">
          <div class="pain-img-slider items-stretch w-full h-full" style="position:relative;max-width:480px">
            <div style="position:absolute;inset:-16px;background:linear-gradient(135deg,rgba(24,145,255,0.08),rgba(0,102,204,0.04));border-radius:24px;z-index:0"></div>
            
            <!-- Slide 1 -->
            <div class="pain-img-slide active h-full">
              <img src="assets/images/pain-point3.png" alt="Disconnected ERP systems causing business pain points" style="position:relative;z-index:1;width:100%;height:100%;object-fit:cover;border-radius:20px;box-shadow:0 24px 64px rgba(24,145,255,0.15);" />
              <!-- Floating warning badge -->
              <div style="position:absolute;top:16px;right:-16px;background:#EF4444;color:#fff;border-radius:12px;padding:10px 16px;box-shadow:0 8px 24px rgba(239,68,68,0.35);z-index:2;display:flex;align-items:center;gap:8px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <div>
                  <div style="font-size:0.65rem;opacity:0.85">Systems Alert</div>
                  <div style="font-size:0.8rem;font-weight:700">4 Issues Found</div>
                </div>
              </div>
              <!-- Floating cost badge -->
              <div style="position:absolute;bottom:-16px;left:16px;background:#fff;border-radius:12px;padding:12px 18px;box-shadow:0 8px 32px rgba(0,0,0,0.12);z-index:2;display:flex;align-items:center;gap:10px;border:1px solid #E2EDF8">
                <div style="width:36px;height:36px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><line x1="12" y1="1" x2="12" y2="23" /><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" /></svg>
                </div>
                <div>
                  <div style="font-size:0.7rem;color:#4A5568">Annual Loss</div>
                  <div style="font-weight:800;color:#EF4444;font-size:1rem">$280K+</div>
                </div>
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="pain-img-slide h-full">
              <img src="assets/images/pain-point2.png" alt="Inventory Challenges" style="position:relative;z-index:1;width:100%;height:100%;object-fit:cover;border-radius:20px;box-shadow:0 24px 64px rgba(24,145,255,0.15);background:#fff;" />
              <!-- Floating warning badge -->
              <div style="position:absolute;top:16px;right:-16px;background:#F59E0B;color:#fff;border-radius:12px;padding:10px 16px;box-shadow:0 8px 24px rgba(245,158,11,0.35);z-index:2;display:flex;align-items:center;gap:8px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <div>
                  <div style="font-size:0.65rem;opacity:0.85">Inventory Sync</div>
                  <div style="font-size:0.8rem;font-weight:700">Delayed 48hrs</div>
                </div>
              </div>
            </div>

            <!-- Slide 3 -->
            <div class="pain-img-slide h-full">
              <img src="assets/images/pain-point3.png" alt="Finance Bottlenecks" style="position:relative;z-index:1;width:100%;height:100%;object-fit:cover;border-radius:20px;box-shadow:0 24px 64px rgba(24,145,255,0.15);background:#fff;" />
              <!-- Floating cost badge -->
              <div style="position:absolute;bottom:-16px;left:16px;background:#fff;border-radius:12px;padding:12px 18px;box-shadow:0 8px 32px rgba(0,0,0,0.12);z-index:2;display:flex;align-items:center;gap:10px;border:1px solid #E2EDF8">
                <div style="width:36px;height:36px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" /></svg>
                </div>
                <div>
                  <div style="font-size:0.7rem;color:#4A5568">Compliance Risk</div>
                  <div style="font-weight:800;color:#EF4444;font-size:1rem">High</div>
                </div>
              </div>
            </div>

          </div>
        </div>
 
 
 
        <!-- Right: Content -->
        <div class="order-1 lg:order-2">
 
          <div class="trust-badge mb-4" style="background:#FEE2E2;color:#EF4444">
            Pain Points We Solve
          </div>
 
          <div class="pain-slider">
 
            <!-- ================= SLIDE 1 ================= -->
            <div class="pain-slide active">
 
              <h2
                style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:16px;line-height:1.2">
                Is Your Business Outgrowing Its Current ERP?
              </h2>
 
              <p style="font-size:1rem;color:#4A5568;margin-bottom:32px;line-height:1.7">
                Disconnected systems and outdated processes cost you time, money, and competitive edge.
              </p>
 
              <div class="flex flex-col gap-4">
 
                <!-- Card 1 -->
                <div class="pain-card" style="transition-delay:100ms">
                  <div style="display:flex;align-items:flex-start;gap:14px">
 
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <ellipse cx="12" cy="5" rx="8" ry="3"></ellipse>
                        <path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"></path>
                        <path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"></path>
                      </svg>
                    </div>
 
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;margin-bottom:4px">
                        Disconnected systems slowing down critical decisions
                      </div>
                      <div style="font-size:0.875rem;color:#4A5568">
                        Data siloed across departments leaves leadership flying blind.
                      </div>
                    </div>
 
                  </div>
                </div>
 
                <!-- Card 2 -->
                <div class="pain-card" style="transition-delay:200ms">
                  <div style="display:flex;align-items:flex-start;gap:14px">
 
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                      </svg>
                    </div>
 
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;margin-bottom:4px">
                        Manual processes draining team productivity and creating errors
                      </div>
                      <div style="font-size:0.875rem;color:#4A5568">
                        Spreadsheets and manual entry introduce costly human errors daily.
                      </div>
                    </div>
 
                  </div>
                </div>
 
                <!-- Card 3 -->
                <div class="pain-card" style="transition-delay:300ms">
                  <div style="display:flex;align-items:flex-start;gap:14px">
 
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                        <line x1="3" y1="3" x2="21" y2="21"></line>
                      </svg>
                    </div>
 
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;margin-bottom:4px">
                        No real-time visibility across finance and supply chain
                      </div>
                      <div style="font-size:0.875rem;color:#4A5568">
                        Outdated reports make proactive decision-making impossible.
                      </div>
                    </div>
 
                  </div>
                </div>
 
                <!-- Card 4 -->
                <div class="pain-card" style="transition-delay:400ms">
                  <div style="display:flex;align-items:flex-start;gap:14px">
 
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"></path>
                      </svg>
                    </div>
 
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;margin-bottom:4px">
                        Costly legacy ERP upgrades delivering no measurable ROI
                      </div>
                      <div style="font-size:0.875rem;color:#4A5568">
                        Old systems demand constant maintenance with diminishing returns.
                      </div>
                    </div>
 
                  </div>
                </div>
 
              </div>
            </div>
 
            <!-- ================= SLIDE 2 ================= -->
            <div class="pain-slide">
 
              <h2
                style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:16px;line-height:1.2">
                Inventory & Supply Chain Challenges
              </h2>
 
              <p style="font-size:1rem;color:#4A5568;margin-bottom:32px;line-height:1.7">
                Poor inventory visibility creates delays, shortages and operational inefficiencies.
              </p>
 
              <div class="flex flex-col gap-4">
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      📦
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Inventory inaccuracies causing stock shortages</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Poor visibility leads to lost sales opportunities.
                      </div>
                    </div>
                  </div>
                </div>
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      🚚
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Inefficient warehouse operations</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Manual tracking slows fulfillment processes.</div>
                    </div>
                  </div>
                </div>
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      🔄
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Supply chain disruptions</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Lack of forecasting impacts business continuity.
                      </div>
                    </div>
                  </div>
                </div>
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      📊
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Limited operational reporting</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Managers lack real-time supply chain insights.
                      </div>
                    </div>
                  </div>
                </div>
 
              </div>
            </div>
 
            <!-- ================= SLIDE 3 ================= -->
            <div class="pain-slide">
 
              <h2
                style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:16px;line-height:1.2">
                Finance & Compliance Bottlenecks
              </h2>
 
              <p style="font-size:1rem;color:#4A5568;margin-bottom:32px;line-height:1.7">
                Financial teams struggle with manual reporting, compliance and growth limitations.
              </p>
 
              <div class="flex flex-col gap-4">
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      📑
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Slow financial closing cycles</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Teams spend excessive time reconciling data.</div>
                    </div>
                  </div>
                </div>
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      🛡️
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Compliance and audit challenges</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Manual tracking increases compliance risks.</div>
                    </div>
                  </div>
                </div>
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      📈
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">ERP cannot scale with growth</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Growing businesses need a flexible platform.</div>
                    </div>
                  </div>
                </div>
 
                <div class="pain-card">
                  <div style="display:flex;gap:14px">
                    <div
                      style="width:40px;height:40px;min-width:40px;border-radius:10px;background:#FEE2E2;display:flex;align-items:center;justify-content:center">
                      💵
                    </div>
                    <div>
                      <div style="font-weight:700;color:#0D1B2A;">Rising operational costs</div>
                      <div style="font-size:0.875rem;color:#4A5568;">Legacy software consumes valuable budget.</div>
                    </div>
                  </div>
                </div>
 
              </div>
            </div>
 
          </div>

          <!-- Carousel Controls -->
          <div class="pain-slider-controls mt-6 flex justify-between items-center bg-white p-2 rounded-full border border-gray-100 shadow-sm max-w-sm mx-auto lg:mx-0">
             <button id="pain-prev" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer" aria-label="Previous Slide">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
             </button>
             <div class="pain-dots flex gap-3">
                <button class="w-2.5 h-2.5 rounded-full bg-blue-600 transition cursor-pointer" aria-label="Go to Slide 1"></button>
                <button class="w-2.5 h-2.5 rounded-full bg-gray-200 hover:bg-gray-300 transition cursor-pointer" aria-label="Go to Slide 2"></button>
                <button class="w-2.5 h-2.5 rounded-full bg-gray-200 hover:bg-gray-300 transition cursor-pointer" aria-label="Go to Slide 3"></button>
             </div>
             <button id="pain-next" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition cursor-pointer" aria-label="Next Slide">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
             </button>
          </div>
          
        </div>
      </div>
 
      <!-- <div class="reveal text-center mt-16">
     
      <p style="font-size:1.25rem;font-style:italic;color:#1891FF;font-weight:600;max-width:600px;margin:0 auto;line-height:1.6">
        "There's a smarter way to run your business — and we'll show you how."
      </p>
    </div> -->
    </div>
  </section>


  <!-- ══════════════════════════════════════════════
     SECTION 5 — SOLUTIONS / SERVICES
══════════════════════════════════════════════ -->
  <section id="solutions" class="section-py" style="background:#F8FBFF">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-12">
        <div class="trust-badge mb-4" style="display:inline-flex">Solutions</div>
        <h2 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:12px">
          End-to-End Microsoft Dynamics 365 Expertise
        </h2>
        <p style="font-size:1rem;color:#4A5568;max-width:520px;margin:0 auto">Tailored ERP solutions that grow with your
          business.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $services = [
          ['icon' => 'assets/images/icons/Dynamics365-Suite.svg', 'title' => 'Dynamics 365 Suite', 'desc' => 'Move legacy systems to the cloud with zero disruption. Structured migration with full data integrity.'],
          ['icon' => 'assets/images/icons/Business-Central.svg', 'title' => 'Dynamics 365 Business Central', 'desc' => 'Unified ERP for growing mid-market businesses. Finance, supply chain, sales — all in one platform.'],
          ['icon' => 'assets/images/icons/Finance.svg', 'title' => 'Dynamics 365 Finance', 'desc' => 'Intelligent financial operations at enterprise scale. Automate and accelerate your financial close cycle.'],
          ['icon' => 'assets/images/icons/Supply-Chain.svg', 'title' => 'Dynamics 365 Supply Chain', 'desc' => 'Resilient, agile supply chain visibility. From procurement to delivery — full operational intelligence.'],
          ['icon' => 'assets/images/icons/Sales.svg', 'title' => 'Dynamics 365 Sales', 'desc' => 'Tailored rollouts guided by seasoned experts. From discovery to go-live, we handle every detail.'],
          ['icon' => 'assets/images/icons/Customer-Engagement.svg', 'title' => 'Dynamics 365 Customer Engagement', 'desc' => 'Long-term partnership beyond go-live. Continuous optimization, updates, and expert support on demand.'],
          ['icon' => 'assets/images/icons/Field-Service.svg', 'title' => 'Dynamics 365 Field Service', 'desc' => 'Long-term partnership beyond go-live. Continuous optimization, updates, and expert support on demand.'],
          ['icon' => 'assets/images/icons/Marketing.svg', 'title' => 'Dynamics 365 Marketing', 'desc' => 'Long-term partnership beyond go-live. Continuous optimization, updates, and expert support on demand.'],
        ];
        $delays = [0, 100, 200, 0, 100, 200];
        foreach ($services as $i => $s): ?>
          <div class="service-card reveal" style="transition-delay:<?= $delays[$i] ?>ms">
            <div class="service-icon">
              <img src="<?= $s['icon'] ?>" alt="<?= $s['title'] ?>" class='w-14'>
            </div>
            <h3 style="font-weight:700;font-size:1.05rem;color:#0D1B2A;margin-bottom:8px"><?= $s['title'] ?></h3>
            <p style="font-size:0.875rem;color:#4A5568;line-height:1.6"><?= $s['desc'] ?></p>
            <a href="#contact" class="learn-more-link">Learn More
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <!-- ══════════════════════════════════════════════
     SECTION 5.5 — STATS BAR (PROVEN TRACK RECORD)
══════════════════════════════════════════════ -->
  <section id="stats-bar" class="py-20 bg-[#F8FBFF]">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center mb-12 reveal">
        <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-[#2E2E48] leading-tight">
          Our Proven Track Record Says It All: Businesses<br class="hidden md:block">
          Got Exclusive Result
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Column 1 -->
        <div class="flex flex-col gap-6 reveal" style="transition-delay: 100ms">
          <!-- Top: White Card -->
          <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-100 flex-1 flex flex-col justify-center">
            <h3 class="text-[3.5rem] leading-none font-black text-[#514D8D] mb-4">82%</h3>
            <h4 class="text-xl font-bold text-slate-800 mb-3">Businesses Meet Expected ROI</h4>
            <p class="text-slate-500 leading-relaxed text-sm">
              Different businesses have achieved the expected ROI on time after the successful implementation of the Microsoft ERP solution.
            </p>
          </div>
          <!-- Bottom: Gradient Visual -->
          <div class="bg-gradient-to-br from-[#413B8A] to-[#2B6CB0] rounded-xl shadow-md h-[280px] flex items-center justify-center relative overflow-hidden">
            <img src="assets/images/state2.jpeg" alt="" class="w-full h-full object-cover">
          </div>
        </div>

        <!-- Column 2 -->
        <div class="flex flex-col gap-6 reveal" style="transition-delay: 200ms">
          <!-- Top: Gradient Visual -->
          <div class="bg-gradient-to-br from-[#413B8A] to-[#2B6CB0] rounded-xl shadow-md h-[280px] flex items-center justify-center relative overflow-hidden">
            <img src="assets/images/state1.jpeg" alt=""  class="w-full h-full object-cover">
          </div>
          <!-- Bottom: White Card -->
          <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-100 flex-1 flex flex-col justify-center">
            <h3 class="text-[3.5rem] leading-none font-black text-[#514D8D] mb-4">2x</h3>
            <h4 class="text-xl font-bold text-slate-800 mb-3">Productivity Increases</h4>
            <p class="text-slate-500 leading-relaxed text-sm">
              Due to the centralized data structure, the overall efficiency and productivity of the team have increased by 2X.
            </p>
          </div>
        </div>

        <!-- Column 3 -->
        <div class="flex flex-col gap-6 reveal" style="transition-delay: 300ms">
          <!-- Top: White Card -->
          <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-100 flex-1 flex flex-col justify-center">
            <h3 class="text-[3.5rem] leading-none font-black text-[#514D8D] mb-4">46%</h3>
            <h4 class="text-xl font-bold text-slate-800 mb-3">Improved Cost Saving</h4>
            <p class="text-slate-500 leading-relaxed text-sm">
              Businesses that have upgraded to Microsoft ERP or CRM solutions have reported improved cost savings while limiting resources.
            </p>
          </div>
          <!-- Bottom: Gradient Visual -->
          <div class="bg-gradient-to-br from-[#413B8A] to-[#2B6CB0] rounded-xl shadow-md h-[280px] relative overflow-hidden flex flex-col justify-between">
            <img src="assets/images/state3.jpeg" alt="" class="w-full h-full object-cover">
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- ══════════════════════════════════════════════
     SECTION 6 — MARQUEE CLIENTS
══════════════════════════════════════════════ -->
  <!-- <section id="clients" class="py-16" style="background:#fff">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-12">
        <div class="trust-badge mb-4" style="display:inline-flex">Our Clients</div>
        <h2 style="font-size:clamp(1.5rem,3vw,2rem);font-weight:800;color:#0D1B2A">Trusted by Businesses Worldwide</h2>
      </div>
    </div>
    <div class="marquee-wrapper mb-8">
      <div class="marquee-track marquee-left">
        <?php
        $client_logos = [
          'assets/images/client/c-1.webp',
          'assets/images/client/c-2.webp',
          'assets/images/client/c-3.webp',
          'assets/images/client/c-4.webp',
          'assets/images/client/c-5.webp',
          'assets/images/client/c-6.webp',
          'assets/images/client/c-7.webp',
          'assets/images/client/c-8.webp',
          'assets/images/client/c-9.webp',
          'assets/images/client/c-10.webp',
          'assets/images/client/c-11.webp',
          'assets/images/client/c-12.webp',
          'assets/images/client/c-13.webp',
          'assets/images/client/c-14.webp',
          'assets/images/client/c-15.webp',
          'assets/images/client/c-16.webp',
          'assets/images/client/c-17.webp',
          'assets/images/client/c-18.webp',
        ];
        ?>
        <?php foreach ($client_logos as $logo): ?>
          <img src="<?= $logo ?>" alt="Client Logo" class="client-logo-img"
            onerror="this.src='https://placehold.co/120x60/f8fbff/1891ff?text=Logo'">
        <?php endforeach; ?>
        <?php foreach ($client_logos as $logo): ?>
          <img src="<?= $logo ?>" alt="Client Logo" class="client-logo-img"
            onerror="this.src='https://placehold.co/120x60/f8fbff/1891ff?text=Logo'">
        <?php endforeach; ?>
        <?php foreach ($client_logos as $logo): ?>
          <img src="<?= $logo ?>" alt="Client Logo" class="client-logo-img"
            onerror="this.src='https://placehold.co/120x60/f8fbff/1891ff?text=Logo'">
        <?php endforeach; ?>
      </div>
    </div>
  </section> -->


  <!-- ══════════════════════════════════════════════
     SECTION 7 — WHY NEVAS
══════════════════════════════════════════════ -->
  <section id="why-nevas" class="section-py" style="background:#fff">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <div>
          <div class="reveal">
            <div class="trust-badge mb-4" style="display:inline-flex">Why Choose Us</div>
            <h2
              style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:40px;line-height:1.2">
              Why 200+ Businesses Choose Nevas Technologies
            </h2>
          </div>
          <div class="flex flex-col gap-2">
            <?php
            $diffs = [
              ['icon' => '<path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'title' => '20+ Years of Microsoft ERP Experience', 'desc' => "Deep domain expertise, not generalist consulting. We've seen every scenario.", 'delay' => 0],
              ['icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>', 'title' => 'Industry-Specific Solutions', 'desc' => 'Configured for your vertical, not off-the-shelf templates that require workarounds.', 'delay' => 150],
              ['icon' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>', 'title' => 'Global Delivery, Local Understanding', 'desc' => 'Serving clients across 50+ countries with cultural fluency and regional expertise.', 'delay' => 300],
              ['icon' => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>', 'title' => 'End-to-End Partnership', 'desc' => 'Strategy → Implementation → Support under one roof. One team, one vision.', 'delay' => 450],
              ['icon' => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/>', 'title' => 'Microsoft Certified Consultants', 'desc' => 'Certified experts at every level of engagement. Gold Partner with proven credentials.', 'delay' => 600],
            ];
            foreach ($diffs as $d): ?>
              <div class="differentiator-item reveal-left" style="transition-delay:<?= $d['delay'] ?>ms">
                <div class="diff-icon-wrap">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2"><?= $d['icon'] ?></svg>
                </div>
                <div>
                  <div style="font-weight:700;color:#0D1B2A;margin-bottom:4px"><?= $d['title'] ?></div>
                  <div style="font-size:0.875rem;color:#4A5568;line-height:1.6"><?= $d['desc'] ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Why Choose Us: Image -->
        <div class="reveal-right flex justify-center">
          <div style="position:relative;width:100%;max-width:480px">
            <div
              style="position:absolute;inset:-16px;background:linear-gradient(135deg,rgba(24,145,255,0.06),rgba(0,102,204,0.03));border-radius:24px;z-index:0">
            </div>
            <img src="assets/images/why-choose-us.jpeg" alt="Nevas Technologies team of Microsoft Dynamics 365 experts"
              style="position:relative;z-index:1;width:100%;border-radius:20px;box-shadow:0 24px 64px rgba(24,145,255,0.15);" />

            <!-- Stats floating card -->
            <div
              style="position:absolute;bottom:-16px;left:-8px;background:#fff;border-radius:14px;padding:14px 20px;box-shadow:0 8px 32px rgba(0,0,0,0.12);z-index:2;border:1px solid #E2EDF8;display:flex;align-items:center;gap:16px">
              <div style="text-align:center">
                <div style="font-size:1.25rem;font-weight:800;color:#1891FF;line-height:1">200+</div>
                <div style="font-size:0.65rem;color:#4A5568;font-weight:500">Clients</div>
              </div>
              <div style="width:1px;height:32px;background:#E2EDF8"></div>
              <div style="text-align:center">
                <div style="font-size:1.25rem;font-weight:800;color:#1891FF;line-height:1">20+</div>
                <div style="font-size:0.65rem;color:#4A5568;font-weight:500">Years</div>
              </div>
              <div style="width:1px;height:32px;background:#E2EDF8"></div>
              <div style="text-align:center">
                <div style="font-size:1.25rem;font-weight:800;color:#22C55E;line-height:1">98%</div>
                <div style="font-size:0.65rem;color:#4A5568;font-weight:500">Satisfaction</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ══════════════════════════════════════════════
     SECTION 8 — INDUSTRIES
══════════════════════════════════════════════ -->
  <!-- <section id="industries" class="section-py" style="background:#F8FBFF">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center reveal mb-12">
      <div class="trust-badge mb-4" style="display:inline-flex">Industries We Serve</div>
      <h2 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:12px">
        Dynamics 365 Solutions Built for Your Industry
      </h2>
      <p style="font-size:1rem;color:#4A5568;max-width:500px;margin:0 auto">Deep vertical expertise across 6 key industries.</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
      <?php
      $industries = [
        ['icon' => '<path d="M2 20h20M5 20V8l7-6 7 6v12M9 20v-6h6v6"/>', 'title' => 'Manufacturing', 'desc' => 'End-to-end production &amp; inventory control'],
        ['icon' => '<path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3m-3 7h8m0 0l-3-3m3 3l-3 3"/>', 'title' => 'Distribution', 'desc' => 'Smarter warehousing and logistics'],
        ['icon' => '<path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>', 'title' => 'Retail', 'desc' => 'Unified commerce and supply visibility'],
        ['icon' => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>', 'title' => 'Professional Services', 'desc' => 'Project-centric ERP for service firms'],
        ['icon' => '<path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>', 'title' => 'Non-Profit', 'desc' => 'Mission-driven financial management'],
        ['icon' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>', 'title' => 'Financial Services', 'desc' => 'Compliant, scalable finance operations'],
      ];
      foreach ($industries as $i => $ind): ?>
      <div class="industry-card reveal" style="transition-delay:<?= $i * 100 ?>ms">
        <div class="industry-icon">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $ind['icon'] ?></svg>
        </div>
        <div class="industry-title"><?= $ind['title'] ?></div>
        <div class="industry-desc"><?= $ind['desc'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section> -->

          <section id="industries" class="bg-slate-50 py-20">
    <div class="max-w-6xl mx-auto px-6">
 
      <div class="text-center mb-16">
        <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
          Industries We Serve
        </span>
 
        <h2 class="mt-5 text-4xl md:text-5xl font-bold text-slate-900">
          Dynamics 365 Solutions Built For Your Industry
        </h2>
 
        <p class="mt-4 text-slate-600 max-w-2xl mx-auto">
          Deep vertical expertise across multiple industries with tailored ERP,
          CRM, analytics, and digital transformation solutions.
        </p>
      </div>
 
      <div class="relative">
 
        <!-- Manufacturing -->
 
        <div class="sticky top-24 mb-8 z-10">
          <div
            class="bg-[#EDF6FF]  from-blue-50 via-white to-indigo-50 rounded-[28px] overflow-hidden shadow-xl border border-blue-100">
 
            <div class="grid lg:grid-cols-2 items-center min-h-[380px]">
 
              <!-- Content -->
              <div class="p-6 md:p-8 lg:p-10">
 
                <span class="text-indigo-700 font-semibold text-base">
                  Manufacturing
                </span>
 
                <h3 class="mt-3 text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                  Streamline Production Operations With Dynamics 365
                </h3>
 
                <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                  Optimize production planning, inventory management,
                  procurement, and financial operations through a connected
                  business platform.
                </p>
 
                <a href="/contact.php"
                  class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-all duration-300">
                  Learn More
                  <span>→</span>
                </a>
 
              </div>
 
              <!-- Image -->
              <div class="flex items-center justify-center h-full p-6 md:p-8 lg:p-10">
 
                <img src="assets/images/industries/Manufacturing.png" alt="Manufacturing"
                  class="w-full max-w-[620px] h-[320px] md:h-[260px] lg:h-[300px] object-cover">
 
              </div>
 
            </div>
 
          </div>
        </div>
 
        <!-- Distribution -->
        <div class="sticky top-28 mb-8 z-20">
          <div
            class="bg-[#EDF6FF]  from-blue-50 via-white to-indigo-50 rounded-[28px] overflow-hidden shadow-xl border border-blue-100">
            <div class="grid lg:grid-cols-2 items-center min-h-[380px]">
              <div class="p-6 md:p-8 lg:p-10">
                <span class="text-indigo-700 font-semibold text-base">Distribution</span>
                <h3 class="mt-3 text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                  Smarter Warehousing & Logistics
                </h3>
                <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                  Gain complete visibility into inventory movement and order fulfillment.
                </p>
                <a href="/contact.php"
                  class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-all duration-300">
                  Learn More →
                </a>
              </div>
              <div class="p-4 md:p-6 flex justify-center lg:justify-end">
                <img src="assets/images/industries/Distribution1.png"
                  class="w-full max-w-[620px] h-[320px] md:h-[260px] lg:h-[300px] object-cover">
              </div>
            </div>
          </div>
        </div>
 
        <!-- Retail -->
        <div class="sticky top-32 mb-8 z-30">
          <div
            class="bg-[#EDF6FF]  from-blue-50 via-white to-indigo-50 rounded-[28px] overflow-hidden shadow-xl border border-blue-100">
            <div class="grid lg:grid-cols-2 items-center min-h-[380px]">
              <div class="p-6 md:p-8 lg:p-10">
                <span class="text-indigo-700 font-semibold text-base">Retail</span>
                <h3 class="mt-3 text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                  Deliver Connected Commerce
                </h3>
                <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                  Connect online, in-store, and supply chain operations on one platform.
                </p>
                <a href="/contact.php"
                  class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-all duration-300">
                  Learn More →
                </a>
              </div>
              <div class="p-4 md:p-6 flex justify-center lg:justify-end">
                <img src="assets/images/industries/Retail.png" class="w-full max-w-[620px] h-[320px] md:h-[260px] lg:h-[300px] object-cover">
              </div>
            </div>
          </div>
        </div>
 
        <!-- Professional Services -->
        <div class="sticky top-36 mb-8 z-40">
          <div
            class="bg-[#EDF6FF]  from-blue-50 via-white to-indigo-50 rounded-[28px] overflow-hidden shadow-xl border border-blue-100">
            <div class="grid lg:grid-cols-2 items-center min-h-[380px]">
              <div class="p-6 md:p-8 lg:p-10">
                <span class="text-indigo-700 font-semibold text-base">Professional Services</span>
                <h3 class="mt-3 text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                  Manage Projects Profitably
                </h3>
                <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                  Improve forecasting, delivery, utilization and client engagement.
                </p>
                <a href="/contact.php"
                  class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-all duration-300">
                  Learn More →
                </a>
              </div>
              <div class="p-4 md:p-6 flex justify-center lg:justify-end">
                <img src="assets/images/industries/Professional Services.png"
                  class="w-full max-w-[620px] h-[320px] md:h-[260px] lg:h-[300px] object-cover">
              </div>
            </div>
          </div>
        </div>
 
        <!-- Non Profit -->
        <div class="sticky top-40 mb-8 z-50">
          <div
            class="bg-[#EDF6FF]  from-blue-50 via-white to-indigo-50 rounded-[28px] overflow-hidden shadow-xl border border-blue-100">
            <div class="grid lg:grid-cols-2 items-center min-h-[380px]">
              <div class="p-6 md:p-8 lg:p-10">
                <span class="text-indigo-700 font-semibold text-base">Non-Profit</span>
                <h3 class="mt-3 text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                  Empower Mission-Driven Organizations
                </h3>
                <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                  Improve donor management, budgeting, transparency and reporting.
                </p>
                <a href="/contact.php"
                  class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-all duration-300">
                  Learn More →
                </a>
              </div>
              <div class="p-4 md:p-6 flex justify-center lg:justify-end">
                <img src="assets/images/industries/NonProfit.png"
                  class="w-full max-w-[620px] h-[320px] md:h-[260px] lg:h-[300px] object-cover">
              </div>
            </div>
          </div>
        </div>
 
        <!-- Financial Services -->
        <div class="sticky top-44 z-[60]">
          <div
            class="bg-[#EDF6FF]  from-blue-50 via-white to-indigo-50 rounded-[28px] overflow-hidden shadow-xl border border-blue-100">
            <div class="grid lg:grid-cols-2 items-center min-h-[380px]">
              <div class="p-6 md:p-8 lg:p-10">
                <span class="text-indigo-700 font-semibold text-base">Financial Services</span>
                <h3 class="mt-3 text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                  Drive Secure Financial Growth
                </h3>
                <p class="mt-4 text-base text-slate-600 leading-relaxed max-w-xl">
                  Automate financial processes and gain real-time business intelligence.
                </p>
                <a href="/contact.php"
                  class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-all duration-300">
                  Learn More →
                </a>
              </div>
              <div class="p-4 md:p-6 flex justify-center lg:justify-end">
                <img src="assets/images/industries/FinancialServices.png"
                  class="w-full max-w-[620px] h-[320px] md:h-[260px] lg:h-[300px] object-cover">
              </div>
            </div>
          </div>
        </div>
 
      </div>
 
    </div>
  </section>
 


 

  <!-- ══════════════════════════════════════════════
     SECTION 9 — PROCESS TIMELINE
══════════════════════════════════════════════ -->
  <!-- <section id="process" class="section-py" style="background:#fff">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center reveal mb-16">
      <div class="trust-badge mb-4" style="display:inline-flex">Our Process</div>
      <h2 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A">A Proven Path to ERP Success</h2>
    </div>

    <div class="hidden lg:block">
      <div style="position:relative;display:flex;justify-content:space-between;align-items:flex-start">
        <svg id="process-line" style="position:absolute;top:28px;left:8%;width:84%;height:4px;z-index:0" viewBox="0 0 800 4" preserveAspectRatio="none">
          <path id="process-line-path" class="process-line-path" d="M0 2 L800 2" stroke="#1891FF" stroke-width="3" stroke-dasharray="8 5" fill="none"/>
        </svg>
        <?php
        $steps = [
          [
            '<path d="M11 2a9 9 0 100 18A9 9 0 0011 2zm0 0"/><path d="M21 21l-4.35-4.35"/>',
            'Discover',
            'Understand your business goals &amp; current system gaps'
          ],
          [
            '<circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/>',
            'Design',
            'Blueprint a solution tailored to your exact workflows'
          ],
          [
            '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
            'Implement',
            'Rapid, structured deployment with minimal disruption'
          ],
          [
            '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
            'Train',
            'Empower your team to confidently adopt the new system'
          ],
          [
            '<circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/>',
            'Support',
            'Ongoing optimization and continuous improvement'
          ],
        ];
        foreach ($steps as $i => $step): ?>
        <div class="process-step reveal" style="transition-delay:<?= $i * 200 ?>ms">
          <div class="step-circle"><?= $i + 1 ?></div>
          <div style="text-align:center;margin-top:16px">
            <div style="width:48px;height:48px;border-radius:12px;background:#E8F4FF;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;color:#1891FF">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $step[0] ?></svg>
            </div>
            <div style="font-weight:700;color:#0D1B2A;font-size:1rem;margin-bottom:6px"><?= $step[1] ?></div>
            <div style="font-size:0.8rem;color:#4A5568;max-width:140px;line-height:1.5"><?= $step[2] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="lg:hidden flex flex-col gap-8 relative">
      <div style="position:absolute;left:27px;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,#1891FF,#0066CC)" class="hidden sm:block"></div>
      <?php foreach ($steps as $i => $step): ?>
      <div class="reveal flex items-start gap-6" style="transition-delay:<?= $i * 100 ?>ms">
        <div class="step-circle flex-shrink-0" style="width:56px;height:56px;font-size:1rem"><?= $i + 1 ?></div>
        <div style="padding-top:8px">
          <div style="width:40px;height:40px;border-radius:10px;background:#E8F4FF;display:flex;align-items:center;justify-content:center;margin-bottom:8px;color:#1891FF">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $step[0] ?></svg>
          </div>
          <div style="font-weight:700;color:#0D1B2A;font-size:1rem;margin-bottom:4px"><?= $step[1] ?></div>
          <div style="font-size:0.875rem;color:#4A5568;line-height:1.6"><?= $step[2] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section> -->


  <!-- ══════════════════════════════════════════════
     SECTION 10 — TESTIMONIALS & CASE STUDIES
══════════════════════════════════════════════ -->

  <!-- <section id="testimonials" class="section-py" style="background:#fff">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center reveal mb-12">
      <div class="trust-badge mb-4" style="display:inline-flex">Success Stories</div>
      <h2 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A">Real Results for Real Businesses</h2>
    </div>

    <div class="reveal mb-16">

      <div id="testimonial-carousel" style="position:relative;">
        <div id="testimonial-track"
             style="display:flex;gap:24px;transition:transform 0.6s cubic-bezier(0.4,0,0.2,1);">
          <?php
          $testimonials = [
            ['JM', 'James Mitchell', 'COO, Pinnacle Manufacturing', 'Nevas Technologies transformed our entire supply chain operations. We now have real-time visibility and our team\'s productivity has soared. Best ERP partner we\'ve worked with.', 'Manufacturing'],
            ['SK', 'Sarah Kowalski', 'CFO, TerraLux Distribution', 'The Business Central implementation was seamless. Nevas\' team understood our unique requirements and delivered on time and within budget. Exceptional expertise.', 'Distribution'],
            ['RP', 'Raj Patel', 'CTO, GlobalServe Solutions', 'Migrating from our legacy system seemed daunting, but Nevas made it effortless. Their cloud migration expertise is unmatched. We went live 2 weeks ahead of schedule.', 'Cloud ERP'],
            ['AM', 'Aisha Mohamed', 'CFO, NexGen Retail', 'Real-time financial dashboards gave us insights we never had before. Nevas delivered a flawless Business Central rollout for our 8 locations across the UAE.', 'Retail'],
            ['TW', 'Thomas Wagner', 'CIO, Alpine Distribution', 'The team\'s ERP readiness assessment alone saved us 6 months of wasted effort. Their methodology is world-class and the results speak for themselves.', 'Distribution'],
            ['PL', 'Priya Lakshmanan', 'VP Ops, HorizonServe', 'From kickoff to go-live in just 10 weeks — unbelievable execution. Our supply chain visibility has improved dramatically and the team loved the training sessions.', 'Supply Chain'],
          ];
          foreach ($testimonials as $i => $t): ?>
          <div class="t-slide" style="flex-shrink:0;box-sizing:border-box;overflow:hidden;">
            <div class="testimonial-card" style="height:100%;">
              <div style="display:flex;gap:3px;margin-bottom:14px">
                <?php for ($s = 0; $s < 5; $s++): ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#F59E0B" stroke="none"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg>
                <?php endfor; ?>
              </div>
              <div class="quote-mark" style="font-size:3rem;margin-bottom:4px">"</div>
              <p style="font-size:0.9rem;color:#4A5568;line-height:1.7;margin-bottom:20px"><?= $t[3] ?></p>
              <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div style="display:flex;align-items:center;gap:12px">
                  <div class="avatar-circle"><?= $t[0] ?></div>
                  <div>
                    <div style="font-weight:700;font-size:0.875rem;color:#0D1B2A"><?= $t[1] ?></div>
                    <div style="font-size:0.75rem;color:#4A5568"><?= $t[2] ?></div>
                  </div>
                </div>
                <span class="industry-pill" style="margin:0;white-space:nowrap"><?= $t[4] ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div style="display:flex;align-items:center;justify-content:center;gap:16px;margin-top:28px">
        <button onclick="testimonialPrev()"
                style="width:40px;height:40px;border-radius:50%;border:2px solid #E2EDF8;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s;color:#4A5568"
                onmouseover="this.style.borderColor='#1891FF';this.style.color='#1891FF'"
                onmouseout="this.style.borderColor='#E2EDF8';this.style.color='#4A5568'">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <div id="testimonial-dots" style="display:flex;gap:8px"></div>
        <button onclick="testimonialNext()"
                style="width:40px;height:40px;border-radius:50%;border:2px solid #E2EDF8;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s;color:#4A5568"
                onmouseover="this.style.borderColor='#1891FF';this.style.color='#1891FF'"
                onmouseout="this.style.borderColor='#E2EDF8';this.style.color='#4A5568'">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
    </div>

  
    <div class="grid md:grid-cols-3 gap-6">
      <?php
      $cases = [
        ['Manufacturing', 'Mid-Market Manufacturer Eliminates Reporting Backlogs with D365 Finance', '40%', 'Reduction in manual reporting time'],
        ['Distribution', 'Regional Distributor Scales Operations Across 12 Countries on Business Central', '65%', 'Improvement in order fulfillment speed'],
        ['Professional Services', 'Consulting Firm Achieves Full Cloud ERP Migration in Under 90 Days', '$2.1M', 'Annual operational savings achieved'],
      ];
      foreach ($cases as $i => $c): ?>
      <div class="case-study-card reveal" style="transition-delay:<?= $i * 100 ?>ms">
        <div class="industry-pill"><?= $c[0] ?></div>
        <h3 style="font-weight:700;font-size:1rem;color:#0D1B2A;margin-bottom:12px;line-height:1.4"><?= $c[1] ?></h3>
        <div class="outcome-metric"><?= $c[2] ?></div>
        <div style="font-size:0.8rem;color:#4A5568;margin-bottom:16px"><?= $c[3] ?></div>
        <a href="#contact" style="color:#1891FF;font-weight:600;font-size:0.875rem;text-decoration:none">Read Case Study →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section> -->



  <!-- ══════════════════════════════════════════════
     SECTION 12 — BLOG / RESOURCES
══════════════════════════════════════════════ -->
  <section id="blog" class="section-py" style="background:#F8FBFF">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-12">
        <div class="trust-badge mb-4" style="display:inline-flex">ERP Insights</div>
        <h2 style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:12px">
          ERP Insights from the Experts
        </h2>
        <p style="font-size:1rem;color:#4A5568">Stay ahead with industry-leading Dynamics 365 knowledge.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-6 mb-10">
        <?php
        $posts = [
          ['Business Central', 'BUSINESS CENTRAL', 'Top 10 Best ERP Software for the Fashion & Apparel Industry', 'The fashion industry is experiencing rapid technological advancements and....', 'https://www.nevastech.com/blog/wp-content/uploads/2024/11/Best-ERP-Software-for-the-fashion-and-appearel.jpg', 'https://www.nevastech.com/blog/top-10-best-erp-software-for-fashion-apparel-industry/'],
          ['Cloud Migration', 'CLOUD MIGRATION', 'Best ERP Software for Construction Industry 2025', 'Construction projects are intricate endeavors with numerous moving parts, where challenges can arise at any stage...', 'https://www.nevastech.com/blog/wp-content/uploads/2024/11/Best-ERP-Software-for-Construction-Industry.jpeg', 'https://www.nevastech.com/blog/best-erp-software-for-construction-industry-2025/'],
          ['Supply Chain', 'SUPPLY CHAIN', 'AI in Microsoft Dynamics 365 Business Central', 'The advent of artificial intelligence (AI) in ERP Software (Enterprise Resource Planning) has introduced groundbreaking efficiencies...', 'https://www.nevastech.com/blog/wp-content/uploads/2024/12/AI-in-BusinessCentral.jpg', 'https://www.nevastech.com/blog/ai-in-microsoft-dynamics-365-business-central/'],
        ];
        foreach ($posts as $i => $post): ?>
          <div class="blog-card reveal" style="transition-delay:<?= $i * 100 ?>ms">
            <div class="blog-img-placeholder">
              <!-- <div class="blog-category-tag"><?= $post[0] ?></div> -->
               <img src="<?= $post[4] ?>" alt="">
            </div>
            <div style="padding:24px">
              <!-- <div style="font-size:0.75rem;color:#1891FF;font-weight:600;margin-bottom:8px"><?= $post[1] ?></div> -->
              <h3 style="font-weight:700;color:#0D1B2A;font-size:1rem;margin-bottom:8px;line-height:1.4"><?= $post[2] ?>
              </h3>
              <p style="font-size:0.85rem;color:#4A5568;line-height:1.6;margin-bottom:16px"><?= $post[3] ?></p>
              <a href="<?= $post[5] ?>" style="color:#1891FF;font-weight:600;font-size:0.875rem;text-decoration:none">Read More →</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="text-center reveal">
        <a href="blog.php" class="btn-outline">Visit Our Blog →</a>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 13 — CONTACT / LEAD FORM
══════════════════════════════════════════════ -->
  <section id="contact" class="section-py" style="background:#fff">
    <div class="max-w-6xl mx-auto px-6">
      <div class="grid lg:grid-cols-2 gap-16 items-center">

        <!-- Left: Copy -->
        <div class="reveal-left">
          <div class="trust-badge mb-4" style="display:inline-flex">Get Started</div>
          <h2
            style="font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:16px;line-height:1.2">
            Ready to Transform Your Business with Dynamics 365?
          </h2>
          <p style="font-size:1rem;color:#4A5568;margin-bottom:32px;line-height:1.7">
            Talk to our experts and get a <strong>free ERP readiness assessment</strong> — no commitment, no jargon.
          </p>
          <div class="flex flex-col gap-4">
            <?php
            $trustPoints = [
              ['Response within 24 hours', 'We take every inquiry seriously'],
              ['Free, no-obligation consultation', 'No pressure, just expert guidance'],
              ['Microsoft Certified experts', 'Gold Partner credentials you can trust'],
            ];
            foreach ($trustPoints as $tp): ?>
              <div class="flex items-center gap-4">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5"
                  style="flex-shrink:0">
                  <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                  <div style="font-weight:600;color:#0D1B2A"><?= $tp[0] ?></div>
                  <div style="font-size:0.85rem;color:#4A5568"><?= $tp[1] ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <div style="margin-top:40px;padding:24px;background:#F8FBFF;border-radius:16px;border:1px solid #E2EDF8">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
              <div
                style="width:40px;height:40px;border-radius:10px;background:#1891FF;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5">
                  <path
                    d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 13.6a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2.84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 10a16 16 0 006 6l.38-.38a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 17.92v-.01z" />
                </svg>
              </div>
              <div>
                <div style="font-weight:700;color:#0D1B2A">Or call us directly</div>
                <div style="color:#1891FF;font-weight:600">+91 98840 42931</div>
              </div>
            </div>
            <div style="font-size:0.8rem;color:#4A5568">Available Mon–Fri, 9am–6pm EST</div>
          </div>
        </div>

        <!-- Right: Form -->
        <div class="reveal-right">
          <div
            style="background:#fff;border-radius:20px;padding:40px;box-shadow:0 8px 48px rgba(24,145,255,0.12);border:1px solid #E2EDF8">
            <h3 style="font-weight:700;font-size:1.25rem;color:#0D1B2A;margin-bottom:28px">Book My Free Consultation
            </h3>

            <div id="form-success" class="form-success mb-4">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                style="display:inline;margin-right:8px">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span id="form-success-text"></span>
            </div>
            <div id="form-error" class="form-error-msg mb-4">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                style="display:inline;margin-right:8px">
                <circle cx="12" cy="12" r="10" />
                <line x1="15" y1="9" x2="9" y2="15" />
                <line x1="9" y1="9" x2="15" y2="15" />
              </svg>
              <span id="form-error-text"></span>
            </div>

            <form id="consultation-form" novalidate>
              <div class="grid grid-cols-2 gap-4">
                <div class="form-group" style="grid-column:span 2">
                  <input type="text" id="full_name" name="full_name" class="form-input" placeholder=" " required
                    autocomplete="name" />
                  <label class="form-label" for="full_name">Full Name *</label>
                </div>
                <div class="form-group" style="grid-column:span 2">
                  <input type="text" id="company_name" name="company_name" class="form-input" placeholder=" " required
                    autocomplete="organization" />
                  <label class="form-label" for="company_name">Company Name *</label>
                </div>
                <div class="form-group">
                  <input type="email" id="work_email" name="work_email" class="form-input" placeholder=" " required
                    autocomplete="email" />
                  <label class="form-label" for="work_email">Work Email *</label>
                </div>
                <div class="form-group">
                  <input type="tel" id="phone_number" name="phone_number" class="form-input" placeholder=" "
                    autocomplete="tel" />
                  <label class="form-label" for="phone_number">Phone Number</label>
                </div>
                <div class="form-group" style="grid-column:span 2">
                  <select id="area_of_interest" name="area_of_interest" class="form-input has-value" required>
                    <option value="">Select an area…</option>
                    <option value="Business Central">Business Central</option>
                    <option value="Finance">Finance</option>
                    <option value="Supply Chain">Supply Chain</option>
                    <option value="Cloud Migration">Cloud Migration</option>
                    <option value="Other">Other</option>
                  </select>
                  <label class="form-label" for="area_of_interest"
                    style="top:-8px;font-size:0.75rem;color:#1891FF;font-weight:600">Area of Interest *</label>
                </div>
                <div class="form-group" style="grid-column:span 2">
                  <textarea id="message" name="message" class="form-input" placeholder=" " rows="3"
                    style="resize:vertical"></textarea>
                  <label class="form-label" for="message">Message (optional)</label>
                </div>
              </div>
              <button type="submit" class="submit-btn" id="submit-btn">
                <span id="btn-text">Book My Free Consultation</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </button>
            </form>
            <p style="font-size:0.75rem;color:#94A3B8;text-align:center;margin-top:16px">
              🔒 Your data is 100% secure and will never be shared.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <?php include 'includes/footer.php'; ?>

  <!-- Global JavaScript -->
  <script src="assets/js/script.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
      const textSlides = document.querySelectorAll(".pain-slide");
      const imgSlides = document.querySelectorAll(".pain-img-slide");
      const dots = document.querySelectorAll(".pain-dots button");
      const btnPrev = document.getElementById("pain-prev");
      const btnNext = document.getElementById("pain-next");
      
      if (textSlides.length > 0) {
        let current = 0;
        let slideInterval;

        const updateDots = (index) => {
          dots.forEach((dot, i) => {
            if (i === index) {
              dot.classList.remove("bg-gray-200", "hover:bg-gray-300");
              dot.classList.add("bg-blue-600");
            } else {
              dot.classList.remove("bg-blue-600");
              dot.classList.add("bg-gray-200", "hover:bg-gray-300");
            }
          });
        };

        const goToSlide = (nextIndex) => {
          if (nextIndex === current) return;
          let prev = current;
          current = nextIndex;

          if (textSlides[prev]) {
            textSlides[prev].classList.remove("active");
            textSlides[prev].classList.add("exiting");
            setTimeout(() => {
              if (textSlides[prev]) textSlides[prev].classList.remove("exiting");
            }, 1000);
          }
          
          if (imgSlides[prev]) {
            imgSlides[prev].classList.remove("active");
            imgSlides[prev].classList.add("exiting");
            setTimeout(() => {
              if (imgSlides[prev]) imgSlides[prev].classList.remove("exiting");
            }, 1000);
          }
   
          if (textSlides[current]) textSlides[current].classList.add("active");
          if (imgSlides[current]) imgSlides[current].classList.add("active");
          
          updateDots(current);
        };

        const nextSlide = () => goToSlide((current + 1) % textSlides.length);
        const prevSlide = () => goToSlide((current - 1 + textSlides.length) % textSlides.length);

        const startTimer = () => {
          clearInterval(slideInterval);
          slideInterval = setInterval(nextSlide, 5000);
        };

        if (btnNext) {
          btnNext.addEventListener("click", () => {
            nextSlide();
            startTimer();
          });
        }

        if (btnPrev) {
          btnPrev.addEventListener("click", () => {
            prevSlide();
            startTimer();
          });
        }

        dots.forEach((dot, i) => {
          dot.addEventListener("click", () => {
            goToSlide(i);
            startTimer();
          });
        });

        // Initialize
        updateDots(current);
        startTimer();
      }
    });
  </script>

</body>

</html>