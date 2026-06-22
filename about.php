<?php
/**
 * about.php — Nevas Technologies About Us
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us — Nevas Technologies</title>

  <meta name="description"
    content="Two Decades of Transforming Businesses Through Microsoft Dynamics 365. Learn more about Nevas Technologies." />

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

<body class="bg-white">

  <?php include 'includes/navbar.php'; ?>

  <!-- ══════════════════════════════════════════════
     SECTION 1 — PAGE HERO
══════════════════════════════════════════════ -->
  <section class="about-hero">
    <!-- Diagonal SVG line pattern overlay -->
    <div class="about-hero-pattern"></div>
    <!-- Soft radial gradient blob -->
    <div class="about-hero-blob"></div>

    <div
      class="max-w-7xl mx-auto px-6 w-full relative z-10 flex flex-col items-center text-center justify-center pt-32 pb-24 min-h-[520px]">

      <!-- Breadcrumb -->
      <div class="absolute top-24 left-6 text-sm font-medium">
        <a href="index.php" style="color:#1891FF;text-decoration:none">Home</a>
        <span style="color:#A0AEC0;margin:0 6px">/</span>
        <span style="color:#FFFFFF">About Us</span>
      </div>

      <!-- Eyebrow tag -->
      <div class="about-hero-entry-1 inline-flex items-center gap-2 mb-6 px-4 py-1.5 rounded-full"
        style="background:rgba(24,145,255,0.15); border:1px solid rgba(24,145,255,0.3); color:#60C3FF;font-size:0.8rem;font-weight:600">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <rect x="4" y="2" width="16" height="20" rx="2" ry="2" />
          <path d="M9 22v-4h6v4" />
          <path d="M8 6h.01" />
          <path d="M16 6h.01" />
          <path d="M12 6h.01" />
          <path d="M12 10h.01" />
          <path d="M12 14h.01" />
          <path d="M16 10h.01" />
          <path d="M16 14h.01" />
          <path d="M8 10h.01" />
          <path d="M8 14h.01" />
        </svg>
        Our Story
      </div>

      <!-- Headline -->
      <h1 class="about-hero-entry-2"
        style="font-size:clamp(2.125rem,5vw,3.25rem);font-weight:800;color:#FFFFFF;line-height:1.15;max-width:800px;margin-bottom:20px;letter-spacing:-0.02em">
        Two Decades of Transforming Businesses Through Microsoft Dynamics 365
      </h1>

      <!-- Subheadline -->
      <p class="about-hero-entry-3"
        style="font-size:1.125rem;color:rgba(255,255,255,0.8);max-width:640px;line-height:1.6">
        We're not just an ERP implementation partner — we're a long-term technology partner committed to your growth,
        your people, and your success.
      </p>
    </div>

    <!-- Downward curved SVG divider -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-10" style="transform: translateY(1px)">
      <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="width:100%;height:60px" fill="#FFFFFF">
        <path d="M0,0 C300,120 900,120 1200,0 L1200,120 L0,120 Z"></path>
      </svg>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 2 — OUR STORY
══════════════════════════════════════════════ -->
  <section id="our-story" class="section-py bg-white">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid lg:grid-cols-12 gap-16">

        <!-- Left: Narrative Text (60% -> roughly col-span-7) -->
        <div class="lg:col-span-7 reveal-left">
          <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;line-height:1.2">
            Where We Started, Where We're Going
          </h2>
          <div style="height:3px;width:60px;background:#1891FF;margin-top:16px;margin-bottom:32px;border-radius:2px">
          </div>

          <div style="font-size:1.05rem;color:#4A5568;line-height:1.75;display:flex;flex-direction:column;gap:20px">
            <p>
              Founded over two decades ago with a singular mission — to help businesses unlock the full power of
              Microsoft ERP. What began as a small team of dedicated Microsoft-certified consultants has grown into a
              global delivery organization trusted by 200+ clients worldwide.
            </p>
            <p>
              We grew alongside Microsoft's own evolution — from Navision to Dynamics NAV, and into the modern
              cloud-first Dynamics 365 platform. Every transition deepened our expertise, and every client engagement
              sharpened our delivery methodology.
            </p>
            <p>
              Today, Nevas Technologies stands at the forefront of ERP-driven digital transformation — and we're just
              getting started. Our focus for the future is doubling down on cloud-native deployments, AI-powered ERP
              capabilities, and industry-specific accelerators that reduce time-to-value for our clients.
            </p>
          </div>
        </div>

        <!-- Right: Vertical Mini Timeline (40% -> roughly col-span-5) -->
        <div class="lg:col-span-5 reveal-right">
          <div class="mini-timeline">
            <?php
            $mini_milestones = [
              ['2004', 'Founded with first Microsoft Dynamics implementation'],
              ['2010', 'Achieved Microsoft Gold Partner status'],
              ['2016', 'Launched dedicated Supply Chain practice'],
              ['2020', 'Crossed 150+ client milestone, global delivery launched'],
              ['Today', '200+ clients, AI-powered ERP, worldwide reach', true]
            ];
            foreach ($mini_milestones as $m):
              $isLatest = isset($m[2]) && $m[2];
              ?>
              <div class="mini-timeline-item">
                <div class="mini-timeline-dot <?= $isLatest ? 'pulse-dot' : '' ?>"></div>
                <div class="mini-timeline-content">
                  <div style="font-weight:700;color:#1891FF;font-size:1.125rem;margin-bottom:4px"><?= $m[0] ?></div>
                  <div style="font-size:0.9rem;color:#0D1B2A;line-height:1.5;font-weight:500"><?= $m[1] ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 3 — MISSION, VISION & VALUES
══════════════════════════════════════════════ -->
  <section id="mission-vision" class="section-py bg-surface">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-16">
        <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:16px">What Drives Everything We Do
        </h2>
        <p style="font-size:1.05rem;color:#4A5568;max-width:700px;margin:0 auto">
          Our mission, vision, and values aren't wall decor — they guide every client engagement, every decision, every
          day.
        </p>
      </div>

      <div class="grid lg:grid-cols-3 gap-8">

        <!-- Mission -->
        <div class="mvv-card reveal" style="transition-delay:0ms">
          <div class="mvv-accent" style="background:#1891FF"></div>
          <div class="mvv-content">
            <svg class="mvv-icon" style="color:#1891FF" width="32" height="32" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10" />
              <circle cx="12" cy="12" r="6" />
              <circle cx="12" cy="12" r="2" />
            </svg>
            <h3 style="font-size:1.25rem;font-weight:700;color:#0D1B2A;margin-bottom:12px">Our Mission</h3>
            <p style="color:#4A5568;line-height:1.6;font-size:0.95rem">
              To empower businesses with intelligent Microsoft Dynamics 365 solutions that simplify complexity, drive
              efficiency, and accelerate growth.
            </p>
          </div>
        </div>

        <!-- Vision -->
        <div class="mvv-card reveal" style="transition-delay:150ms">
          <div class="mvv-accent" style="background:#0066CC"></div>
          <div class="mvv-content">
            <svg class="mvv-icon" style="color:#0066CC" width="32" height="32" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="3" />
              <path
                d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
            </svg>
            <h3 style="font-size:1.25rem;font-weight:700;color:#0D1B2A;margin-bottom:12px">Our Vision</h3>
            <p style="color:#4A5568;line-height:1.6;font-size:0.95rem">
              To be the most trusted Microsoft Dynamics 365 partner globally — known for expertise, integrity, and
              transformative client outcomes.
            </p>
          </div>
        </div>

        <!-- Values -->
        <div class="mvv-card reveal" style="transition-delay:300ms">
          <div class="mvv-accent" style="background:linear-gradient(90deg, #1891FF, #0066CC)"></div>
          <div class="mvv-content">
            <svg class="mvv-icon" style="color:#1891FF" width="32" height="32" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <path d="M6 3h12l4 6-10 13L2 9z" />
              <path d="M11 3L8 9l4 13" />
              <path d="M13 3l3 6-4 13" />
              <path d="M2 9h20" />
            </svg>
            <h3 style="font-size:1.25rem;font-weight:700;color:#0D1B2A;margin-bottom:12px">Our Values</h3>
            <div style="display:flex;flex-wrap:wrap;gap:8px">
              <?php
              $values = ['Client-First Mindset', 'Integrity', 'Excellence', 'Innovation', 'People Over Process'];
              foreach ($values as $v):
                ?>
                <span
                  style="background:#E8F4FF;color:#1891FF;font-weight:600;font-size:0.75rem;padding:6px 12px;border-radius:100px"><?= $v ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 4 — BY THE NUMBERS
══════════════════════════════════════════════ -->
  <section id="impact-numbers" class="section-py relative bg-white">
    <!-- Subtle top blue tint stripe -->
    <div class="absolute top-0 left-0 w-full h-2" style="background:linear-gradient(90deg, #1891FF, #0066CC, #60C3FF)">
    </div>
    <!-- Dot grid background -->
    <div class="impact-dot-bg"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="text-center reveal mb-16">
        <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:12px">Our Impact in Numbers</h2>
        <p style="font-size:1.05rem;color:#4A5568;font-style:italic;max-width:700px;margin:0 auto">
          Every number represents a business transformed, a challenge solved, and a partnership built for the long term.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-12">
        <?php
        $stats = [
          [200, '+', 'Clients Served Globally'],
          [20, '+', 'Years of Microsoft ERP Experience'],
          [50, '+', 'Countries Reached'],
          [95, '%', 'Client Retention Rate'],
          [500, '+', 'Successful ERP Implementations']
        ];
        foreach ($stats as $i => $st):
          // Add vertical dividers on desktop
          $borderClass = ($i % 3 !== 2) ? 'lg:border-r lg:border-gray-200' : '';
          ?>
          <div class="text-center px-6 reveal <?= $borderClass ?>" style="transition-delay:<?= $i * 50 ?>ms">
            <div class="counter text-6xl font-black mb-3" style="color:#1891FF" data-target="<?= $st[0] ?>"
              data-suffix="<?= $st[1] ?>">0</div>
            <div style="font-size:1rem;color:#4A5568;font-weight:500"><?= $st[2] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 5 — WHAT MAKES US DIFFERENT
══════════════════════════════════════════════ -->
  <section id="diff" class="section-py bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-16">
        <h2
          style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:16px;max-width:800px;margin-left:auto;margin-right:auto;line-height:1.2">
          We're Not Just Implementers — We're Your ERP Partner for Life
        </h2>
        <p style="font-size:1.05rem;color:#4A5568;max-width:640px;margin:0 auto">
          What sets Nevas apart isn't just experience — it's how we show up for our clients, every step of the way.
        </p>
      </div>

      <div class="grid lg:grid-cols-12 gap-12 lg:gap-20 items-center">

        <!-- Left: Abstract Illustration (60% -> col-span-7) -->
        <div class="hidden lg:block lg:col-span-7 reveal-left">
          <div
            class="relative w-full h-[500px] flex items-center justify-center bg-white rounded-[24px] shadow-[0_24px_64px_rgba(24,145,255,0.1)] overflow-hidden">
            <img src="assets/images/partnership-illustration.png" alt="Nevas Partnership"
              class="w-full h-full object-cover" />

            <!-- Floating badges overlay -->
            <div class="float-badge badge-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="#22C55E" stroke-width="3">
                <path d="M20 6L9 17l-5-5" />
              </svg> Microsoft Certified</div>
            <div class="float-badge badge-2"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="#22C55E" stroke-width="3">
                <path d="M20 6L9 17l-5-5" />
              </svg> Global Delivery</div>
            <div class="float-badge badge-3"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="#22C55E" stroke-width="3">
                <path d="M20 6L9 17l-5-5" />
              </svg> 20+ Years</div>
          </div>
        </div>

        <!-- Right: List (40% -> col-span-5) -->
        <div class="lg:col-span-5 flex flex-col">
          <?php
          $diffs = [
            ['<path d="M12 15l-3 3-3-3m6 0l3-3 3 3"/>', 'Deep Microsoft Specialization', 'Dynamics 365 is not one of many services. It is our singular, undivided focus.'],
            ['<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>', 'Global Reach, Local Expertise', 'We understand regional business nuances across industries and geographies worldwide.'],
            ['<path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 9.36l-7.1 7.1a1 1 0 01-1.4 0l-2.8-2.8a1 1 0 010-1.4l7.1-7.1a6 6 0 019.36-7.94l-3.77 3.77z"/>', 'Full Lifecycle Support', 'Strategy, implementation, training, support, and optimization — all under one roof.'],
            ['<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>', 'Industry-Configured Solutions', 'We never install vanilla ERP. Every solution is configured to match your exact workflows.'],
            ['<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>', 'People-First Delivery', 'Our consultants become an extension of your team, not just an outside vendor.']
          ];
          foreach ($diffs as $i => $d):
            ?>
            <div class="diff-row reveal-right" style="transition-delay:<?= $i * 120 ?>ms">
              <div class="diff-icon-box">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2"><?= $d[0] ?></svg>
              </div>
              <div class="diff-text">
                <div class="diff-title"><?= $d[1] ?></div>
                <div class="diff-desc"><?= $d[2] ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 6 — OUR JOURNEY / TIMELINE
══════════════════════════════════════════════ -->
  <section id="journey" class="section-py bg-white">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-20">
        <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:12px">20+ Years of Growth, Innovation
          & Partnership</h2>
        <p style="font-size:1.05rem;color:#4A5568">A story built one successful implementation at a time.</p>
      </div>

      <!-- Timeline Container -->
      <div class="journey-timeline" id="journey-timeline">
        <!-- The vertical central line -->
        <div class="journey-line"></div>

        <?php
        $journey = [
          ['2004', 'Nevas Technologies founded. First Microsoft Dynamics implementation delivered successfully.'],
          ['2007', 'Reached 25-client milestone. Expanded deep into the manufacturing vertical.'],
          ['2010', 'Achieved Microsoft Gold Partner status — a defining recognition of our expertise.'],
          ['2013', 'Expanded service offering into Distribution and Retail industries.'],
          ['2016', 'Launched dedicated Dynamics 365 Supply Chain Management practice.'],
          ['2018', 'Migrated first wave of clients to the Dynamics 365 cloud platform.'],
          ['2020', 'Crossed 150+ client milestone. Built full remote delivery capability globally.'],
          ['2022', 'Established Finance & Operations practice. Global delivery team fully operational.'],
          ['2024', 'Crossed 200+ clients served. Introduced AI-powered ERP capabilities.'],
          ['Today 🔵', 'Trusted globally, growing stronger — one transformation at a time.']
        ];

        foreach ($journey as $i => $j):
          // Desktop alternate: even index = left side, odd index = right side
          $isLeft = ($i % 2 === 0);
          $cardClass = $isLeft ? 'journey-card-left' : 'journey-card-right';
          $isLast = ($i === count($journey) - 1);
          ?>
          <div class="journey-node scroll-anim-node <?= $cardClass ?>">
            <div class="journey-node-dot <?= $isLast ? 'pulse-ring' : '' ?>">
              <div class="inner-dot"></div>
            </div>
            <div class="journey-card">
              <div class="journey-year"><?= $j[0] ?></div>
              <div class="journey-desc"><?= $j[1] ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 7 — GLOBAL PRESENCE
══════════════════════════════════════════════ -->
  <section id="global" class="section-py bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

      <!-- Section Heading -->
      <div class="text-center mb-16">
        <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4">
          Delivering Transformation Across India & USA
        </h2>
        <p class="text-lg text-slate-600 max-w-2xl mx-auto">
          Empowering businesses with digital transformation solutions across two strategic markets.
        </p>
      </div>

      <!-- World Map -->
      <div class="relative max-w-6xl mx-auto">

        <img src="assets/images/world-map.svg" alt="India and USA Presence" class="w-full h-auto opacity-90">

        <!-- USA Pin -->
        <div class="absolute top-[28%] left-[23%] group">
          <div class="relative flex items-center justify-center">

            <!-- Pulse -->
            <span class="absolute h-8 w-8 rounded-full bg-blue-500/30 animate-ping"></span>

            <!-- Dot -->
            <span class="relative h-4 w-4 rounded-full bg-blue-600 border-4 border-white shadow-xl"></span>

            <!-- Tooltip -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 whitespace-nowrap
                        bg-slate-900 text-white text-sm px-4 py-2 rounded-xl
                        opacity-0 group-hover:opacity-100 transition duration-300 shadow-xl">
              🇺🇸 USA Office
            </div>

          </div>
        </div>

        <!-- India Pin -->
        <div class="absolute top-[40%] left-[70%] group">
          <div class="relative flex items-center justify-center">

            <!-- Pulse -->
            <span class="absolute h-8 w-8 rounded-full bg-orange-500/30 animate-ping"></span>

            <!-- Dot -->
            <span class="relative h-4 w-4 rounded-full bg-orange-500 border-4 border-white shadow-xl"></span>

            <!-- Tooltip -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 whitespace-nowrap
                        bg-slate-900 text-white text-sm px-4 py-2 rounded-xl
                        opacity-0 group-hover:opacity-100 transition duration-300 shadow-xl">
              🇮🇳 India Office
            </div>

          </div>
        </div>

      </div>

      <!-- Region Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-3xl mx-auto mt-20">

        <!-- USA Card -->
        <div class="group max-w-md mx-auto bg-white border border-slate-200 rounded-3xl p-8
            shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
          <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-5">
            🇺🇸
          </div>

          <h3 class="text-2xl font-bold text-slate-900 mb-3">
            United States
          </h3>

          <p class="text-slate-600 leading-relaxed">
            Our primary market with strong client partnerships across
            technology, healthcare, finance, and enterprise sectors.
          </p>
        </div>

        <!-- India Card -->
        <div class="group max-w-md mx-auto bg-white border border-slate-200 rounded-3xl p-8
            shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
          <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl mb-5">
            🇮🇳
          </div>

          <h3 class="text-2xl font-bold text-slate-900 mb-3">
            India
          </h3>

          <p class="text-slate-600 leading-relaxed">
            Innovation and delivery hub supporting global digital
            transformation initiatives across multiple industries.
          </p>
        </div>

      </div>

    </div>

    <!-- Tagline strip -->
    <div class="w-full mt-16 py-8"
      style="background:#1891FF;color:#fff;text-align:center;font-size:1.25rem;font-weight:600">
      Wherever your business operates, Nevas is there.
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 8 — INDUSTRIES WE'VE TRANSFORMED
══════════════════════════════════════════════ -->
  <section id="industries-3d" class="section-py bg-white">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-16">
        <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:12px">Deep Expertise Across the
          Sectors That Matter</h2>
        <p style="font-size:1.05rem;color:#4A5568;max-width:800px;margin:0 auto">
          Each industry solution is pre-configured with Nevas accelerators — reducing implementation time and cost.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 perspective-container">
        <?php
        $flipInds = [
          ['<path d="M2 20h20M5 20V8l7-6 7 6v12M9 20v-6h6v6"/>', 'Manufacturing', 'End-to-end production & inventory control', '12+ Clients', 'Streamline shop floor operations, production planning, and inventory with D365 SCM'],
          ['<path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3m-3 7h8m0 0l-3-3m3 3l-3 3"/>', 'Distribution & Logistics', 'Smarter warehousing and last-mile visibility', '25+ Clients', 'Optimize fulfillment, warehouse management, and supplier collaboration with D365'],
          ['<path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>', 'Retail & eCommerce', 'Unified commerce and real-time supply visibility', '18+ Clients', 'Connect your POS, inventory, and financials in one intelligent cloud platform'],
          ['<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>', 'Professional Services', 'Project-centric ERP for service-led businesses', '15+ Clients', 'Manage projects, resources, and billing with Dynamics 365 Project Operations'],
          ['<path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>', 'Non-Profit & NGO', 'Mission-driven financial management', '20+ Clients', 'Transparent fund accounting, grant management, and donor reporting in one system'],
          ['<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>', 'Financial Services', 'Compliant, scalable financial operations', '10+ Clients', 'Automate compliance, reporting, and multi-entity financials with D365 Finance'],
        ];
        foreach ($flipInds as $i => $fi):
          ?>
          <div class="flip-card reveal" style="transition-delay:<?= ($i % 3) * 100 ?>ms">
            <div class="flip-card-inner">
              <!-- Front -->
              <div class="flip-card-front">
                <svg class="mb-4" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#1891FF"
                  stroke-width="1.5"><?= $fi[0] ?></svg>
                <h3 style="font-weight:700;color:#0D1B2A;font-size:1.125rem;margin-bottom:8px"><?= $fi[1] ?></h3>
                <p style="font-size:0.875rem;color:#4A5568;margin-bottom:16px"><?= $fi[2] ?></p>
                <span
                  style="display:inline-block;background:#E8F4FF;color:#1891FF;font-size:0.7rem;font-weight:600;padding:4px 10px;border-radius:100px"><?= $fi[3] ?></span>
              </div>
              <!-- Back -->
              <div class="flip-card-back">
                <svg class="mb-4" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff"
                  stroke-width="1.5"><?= $fi[0] ?></svg>
                <h3 style="font-weight:700;color:#fff;font-size:1.125rem;margin-bottom:12px"><?= $fi[1] ?></h3>
                <p style="font-size:0.875rem;color:rgba(255,255,255,0.9);line-height:1.6;margin-bottom:auto"><?= $fi[4] ?>
                </p>
                <a href="#"
                  style="color:#fff;font-weight:600;font-size:0.85rem;text-decoration:underline;margin-top:16px;display:inline-block">Explore
                  Solutions →</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 9 — PARTNERS & TECH ECOSYSTEM
══════════════════════════════════════════════ -->
  <section id="ecosystem" class="section-py bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-12">
        <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:12px">Built on a Foundation of
          World-Class Technology</h2>
        <p style="font-size:1.05rem;color:#4A5568">We leverage the full Microsoft ecosystem to deliver end-to-end
          business transformation.</p>
      </div>
    </div>

    <!-- Marquee -->
    <div class="marquee-wrapper mb-8">
      <div class="marquee-track marquee-left">

        <?php
        $partners = [
          [
            'name' => 'Microsoft',
            'logo' => 'assets\images\partners\microsoft.png'
          ],
          [
            'name' => 'Microsoft Azure',
            'logo' => 'assets\images\partners\Microsoft_Azure.png'
          ],
          [
            'name' => 'Dynamics 365',
            'logo' => 'assets\images\partners\dynamics-365.webp'
          ],
          [
            'name' => 'Microsoft 365',
            'logo' => 'assets\images\partners\Microsoft_365.png'
          ],
          [
            'name' => 'Power BI',
            'logo' => 'assets\images\partners\power-bi.webp'
          ],
          [
            'name' => 'Power Platform',
            'logo' => 'assets\images\partners\PowerPlatform.png'
          ],
          [
            'name' => 'Power Automate',
            'logo' => 'assets\images\partners\microsoft-power-automate.webp'
          ],
          [
            'name' => 'Microsoft Teams',
            'logo' => 'assets\images\partners\microsoft-teams.png'
          ]
        ];

        for ($i = 0; $i < 3; $i++):
          foreach ($partners as $partner):
            ?>
            <div class="partner-box">
              <img src="<?= $partner['logo'] ?>" alt="<?= $partner['name'] ?>" class="partner-logo">
              <span><?= $partner['name'] ?></span>
            </div>
            <?php
          endforeach;
        endfor;
        ?>

      </div>
    </div>

    <div class="text-center max-w-4xl mx-auto px-6">
      <p style="font-style:italic;color:#4A5568;font-size:0.95rem">
        "An integrated Microsoft ecosystem means one connected experience — from ERP to analytics to automation."
      </p>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 10 — FREQUENTLY ASKED QUESTIONS
══════════════════════════════════════════════ -->
  <section id="faq" class="section-py bg-white">
    <div class="max-w-4xl mx-auto px-6">
      <div class="text-center reveal mb-16">
        <h2 style="font-size:2.375rem;font-weight:800;color:#0D1B2A;margin-bottom:12px">Frequently Asked Questions</h2>
        <p style="font-size:1.05rem;color:#4A5568">Common questions from our prospective partners.</p>
      </div>

      <div class="faq-container reveal" style="transition-delay: 150ms">
        <?php
        $faqs = [
          ['What exactly does an ERP implementation partner do?', 'An ERP partner like Nevas Technologies guides you through the entire lifecycle of implementing a new system. We analyze your business processes, configure Microsoft Dynamics 365 to fit your exact needs, migrate your data, train your team, and provide ongoing support to ensure you get maximum ROI from the platform.'],
          ['Why choose Microsoft Dynamics 365 over other ERPs?', 'Dynamics 365 offers unparalleled flexibility, scalability, and seamless integration with the Microsoft ecosystem (Office 365, Power BI, Teams, Azure). It combines ERP and CRM capabilities in the cloud, allowing businesses to adapt quickly to changing market conditions with AI-driven insights.'],
          ['How long does a typical Dynamics 365 implementation take?', 'Implementation timelines vary widely based on the complexity of your business, the number of modules required, and the amount of customization. A standard implementation can take anywhere from 3 to 9 months, but our pre-configured industry accelerators often help reduce this time significantly.'],
          ['Do you provide support after the system goes live?', 'Absolutely. Our "Full Lifecycle Support" means we do not just hand over the keys and walk away. We offer dedicated managed services, continuous optimization, troubleshooting, and training to ensure your system evolves with your business.'],
          ['Can Dynamics 365 integrate with our existing software?', 'Yes. Microsoft Dynamics 365 is highly extensible and features a robust API. Whether through native connectors, the Power Platform, or custom API integrations, we can seamlessly connect D365 to your existing third-party applications, e-commerce platforms, or legacy databases.']
        ];
        foreach ($faqs as $i => $faq):
          ?>
          <div class="faq-item">
            <button class="faq-question">
              <span><?= $faq[0] ?></span>
              <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2">
                <path d="M6 9l6 6 6-6" />
              </svg>
            </button>
            <div class="faq-answer">
              <div class="faq-answer-inner">
                <?= $faq[1] ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
     SECTION 11 — CTA / CONTACT
══════════════════════════════════════════════ -->

  <section id="about-cta" class="about-cta-section">
    <div class="about-cta-left reveal-left">
      <h2 style="font-size:2.25rem;font-weight:800;color:#fff;margin-bottom:16px;line-height:1.2">
        Want to Know More About Nevas? Let's Talk.
      </h2>
      <p style="font-size:1.05rem;color:rgba(255,255,255,0.8);margin-bottom:32px;line-height:1.6">
        Whether you're exploring ERP options or ready to start your transformation — our team is here to guide you.
      </p>

      <div class="flex flex-col gap-4 mb-8">
        <div class="flex items-center gap-3 text-white font-medium">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="3">
            <path d="M20 6L9 17l-5-5" />
          </svg>
          Free, no-obligation consultation
        </div>
        <div class="flex items-center gap-3 text-white font-medium">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="3">
            <path d="M20 6L9 17l-5-5" />
          </svg>
          Response within 24 hours
        </div>
        <div class="flex items-center gap-3 text-white font-medium">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ADE80" stroke-width="3">
            <path d="M20 6L9 17l-5-5" />
          </svg>
          Microsoft Certified experts ready to help
        </div>
      </div>

      <div style="font-size:0.85rem;color:rgba(255,255,255,0.9);font-style:italic">
        Join 200+ businesses already transforming with Nevas.
      </div>
    </div>

    <div class="about-cta-right reveal-right">
      <div class="about-cta-card">
        <div class="text-center mb-8">
          <span
            class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-xs font-bold tracking-wider uppercase mb-4">
            Free Consultation
          </span>

          <h3 class="text-3xl font-extrabold text-slate-900 leading-tight">
            Book My Free
            <span class="bg-gradient-to-r from-blue-500 to-blue-700 bg-clip-text text-transparent">
              Consultation
            </span>
          </h3>

          <p class="mt-3 text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">
            Speak with our experts and discover the best solution for your business needs.
          </p>
        </div>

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
            <div class="md:col-span-2">
              <label for="full_name" class="block text-sm font-semibold text-slate-700 mb-2">
                Full Name <span class="text-red-500">*</span>
              </label>

              <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 14a4 4 0 10-8 0m8 0a6 6 0 016 6H2a6 6 0 016-6m8 0a4 4 0 10-8 0" />
                  </svg>
                </span>

                <input type="text" id="full_name" name="full_name" required autocomplete="name"
                  placeholder="Enter your full name"
                  class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-4 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300">
              </div>
            </div>

            <!-- Company Name -->
            <div class="md:col-span-2">
              <label for="company_name" class="block text-sm font-semibold text-slate-700 mb-2">
                Company Name <span class="text-red-500">*</span>
              </label>

              <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                  </svg>
                </span>

                <input type="text" id="company_name" name="company_name" required autocomplete="organization"
                  placeholder="Enter company name"
                  class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-4 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300">
              </div>
            </div>

            <!-- Work Email -->
            <div>
              <label for="work_email" class="block text-sm font-semibold text-slate-700 mb-2">
                Work Email <span class="text-red-500">*</span>
              </label>

              <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l9 6 9-6m-18 0a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z" />
                  </svg>
                </span>

                <input type="email" id="work_email" name="work_email" required autocomplete="email"
                  placeholder="name@company.com"
                  class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-4 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300">
              </div>
            </div>

            <!-- Phone Number -->
            <div>
              <label for="phone_number" class="block text-sm font-semibold text-slate-700 mb-2">
                Phone Number <span class="text-red-500">*</span>
              </label>

              <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a2 2 0 011.9 1.37l1.09 3.27a2 2 0 01-.45 2.11l-1.27 1.27a16 16 0 006.36 6.36l1.27-1.27a2 2 0 012.11-.45l3.27 1.09A2 2 0 0121 18.72V22a2 2 0 01-2 2h-1C9.16 24 0 14.84 0 3V2a2 2 0 012-2h1z" />
                  </svg>
                </span>

                <input type="tel" id="phone_number" name="phone_number" required autocomplete="tel"
                  placeholder="+91 98765 43210" pattern="[0-9+\s()-]{10,15}"
                  class="w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-4 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300">
              </div>
            </div>

            <!-- Area of Interest -->
            <div class="col-span-2">
              <label for="area_of_interest" class="mb-2 block text-sm font-semibold text-slate-700">
                Area of Interest <span class="text-red-500">*</span>
              </label>

              <div class="relative">
                <select id="area_of_interest" name="area_of_interest" required
                  class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 pr-12 text-slate-800 shadow-sm transition-all duration-200 outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 hover:border-slate-300">

                  <option value="" selected disabled>Select an area</option>
                  <option value="Business Central">Business Central</option>
                  <option value="Finance">Finance</option>
                  <option value="Supply Chain">Supply Chain</option>
                  <option value="Cloud Migration">Cloud Migration</option>
                  <option value="Other">Other</option>
                </select>

                <!-- Custom Dropdown Icon -->
                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center">
                  <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Message -->
            <div class="md:col-span-2">
              <label for="message" class="block text-sm font-semibold text-slate-700 mb-2">
                Message
                <span class="text-slate-400 font-normal">(Optional)</span>
              </label>

              <div class="relative">
                <!-- Icon -->
                <div class="absolute top-4 left-4 text-slate-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 10h8M8 14h5M5 21l1.5-4.5A9 9 0 1119.5 17L5 21z" />
                  </svg>
                </div>

                <textarea id="message" name="message " rows="5"
                  placeholder="Tell us about your project, requirements, or challenges..."
                  class="w-full min-w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-4 text-slate-800 placeholder:text-slate-400 resize-y min-h-[140px] outline-none transition-all duration-300 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"></textarea>
              </div>

              <p class="mt-2 text-xs text-slate-500">
                Share any details that will help us prepare for the consultation.
              </p>
            </div>

          </div>
          <button type="submit" class="submit-btn" id="submit-btn" style="margin-top: 16px;">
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

  </section>

  <?php include 'includes/footer.php'; ?>

  <!-- Global JavaScript -->
  <script src="assets/js/script.js"></script>

</body>

</html>