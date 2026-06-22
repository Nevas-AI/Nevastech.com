<?php
/**
 * solutions/dynamics-365-finance.php — Nevas Technologies
 * Dynamics 365 Finance Solution Page
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Microsoft Dynamics 365 Finance | Nevas Technologies</title>
  <meta name="description" content="Accelerate finance operations with Microsoft Dynamics 365 Finance. Gain visibility, automate workflows, and improve decision-making with Nevas Technologies." />
  <meta name="keywords" content="Dynamics 365 Finance, Finance Management, ERP, Automation, Cash Flow, Nevas Technologies" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1891FF',
            'primary-dark': '#0066CC',
            'surface': '#F8FBFF',
            'text-primary': '#0D1B2A',
            'text-secondary': '#4A5568'
          },
          fontFamily: { sans: ['Inter', 'sans-serif'] }
        }
      }
    }
  </script>

  <link rel="stylesheet" href="../assets/css/style.css" />

  <style>
    .finance-hero {
      position: relative;
      overflow: hidden;
      background:
        radial-gradient(circle at top left, rgba(24, 145, 255, 0.08), transparent 18%),
        radial-gradient(circle at bottom right, rgba(76, 201, 240, 0.05), transparent 16%),
        linear-gradient(90deg, #0a1020 0%, #0f1831 48%, #0c1327 100%);
      padding: 140px 0 90px;
    }

    .finance-hero::before,
    .finance-hero::after {
      content: '';
      position: absolute;
      border-radius: 999px;
      filter: blur(10px);
      pointer-events: none;
    }

    .finance-hero::before {
      width: 240px;
      height: 240px;
      background: rgba(24, 145, 255, 0.08);
      left: 10%;
      top: 18%;
    }

    .finance-hero::after {
      width: 180px;
      height: 180px;
      background: rgba(37, 99, 235, 0.06);
      right: 8%;
      bottom: 10%;
    }

    .finance-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 0.6rem 1rem;
      border-radius: 999px;
      background: rgba(24, 145, 255, 0.1);
      color: #8ec8ff;
      font-size: 0.9rem;
      font-weight: 700;
      letter-spacing: 0.02em;
      margin-bottom: 1rem;
    }

    .finance-dashboard {
      position: relative;
      background: linear-gradient(180deg, #101b36 0%, #0d1429 100%);
      border: 1px solid rgba(148, 163, 184, 0.16);
      border-radius: 28px;
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.35);
      padding: 24px;
      overflow: hidden;
    }

    .finance-dashboard::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, rgba(24,145,255,0.04), transparent 20%, transparent 80%, rgba(24,145,255,0.04));
      pointer-events: none;
    }

    .dashboard-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
    }

    .dashboard-dots span {
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 999px;
      background: #334155;
      margin-right: 6px;
    }

    .dashboard-chart {
      background: linear-gradient(180deg, #121d3d 0%, #0d1630 100%);
      border-radius: 18px;
      padding: 18px;
      position: relative;
      min-height: 320px;
      border: 1px solid rgba(148, 163, 184, 0.12);
    }

    .chart-bars {
      position: absolute;
      left: 18px;
      right: 18px;
      bottom: 18px;
      height: 220px;
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      align-items: end;
      gap: 12px;
    }

    .chart-bars div {
      background: linear-gradient(180deg, #49a7ff 0%, #0b6bd8 100%);
      border-radius: 999px 999px 8px 8px;
      opacity: 0.88;
    }

    .chart-labels {
      position: absolute;
      left: 18px;
      right: 18px;
      bottom: 0;
      display: flex;
      justify-content: space-between;
      color: #7d8aaa;
      font-size: 0.75rem;
      font-weight: 600;
    }

    .stat-pill {
      background: linear-gradient(180deg, #102047 0%, #0c1735 100%);
      border: 1px solid rgba(148, 163, 184, 0.12);
      border-radius: 16px;
      padding: 14px 16px;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
    }

    .feature-panel {
      background: #fff;
      border: 1px solid #e9f0fb;
      border-radius: 18px;
      padding: 28px;
      box-shadow: 0 18px 46px rgba(15, 35, 78, 0.06);
    }

    .finance-image-wrap {
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      width: 100%;
      margin-left: auto;
      margin-right: auto;
    }

    .finance-image-wrap img {
      width: 800px;
      height: auto;
      display: block;
      object-fit: contain;
      transform: scale(1.08);
      filter: drop-shadow(0 28px 40px rgba(0, 0, 0, 0.35));
    }

    @media (max-width: 1024px) {
      .finance-hero { padding-top: 120px; }
      .finance-image-wrap { max-width: 560px; }
      .finance-image-wrap img { transform: scale(1); }
    }
  </style>
</head>

<body>
  <?php include '../includes/navbar.php'; ?>

  <section class="finance-hero">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <div class="reveal-left">
          <div class="finance-badge">
            <span>●</span>
            Microsoft Dynamics 365 Finance
          </div>
          <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white leading-tight mb-6">
            Modern finance operations for a faster, smarter business.
          </h1>
          <p class="text-lg text-slate-300 leading-8 mb-8 max-w-2xl">
            Automate financial processes, improve cash visibility, and make confident decisions with a unified ERP platform built for scale.
          </p>
          <div class="flex flex-wrap gap-4 mb-6">
            <a href="#contact" class="inline-flex items-center justify-center rounded-full bg-[#1891FF] px-7 py-3.5 text-base font-semibold text-white shadow-lg shadow-blue-500/20 hover:bg-[#0B6BD8] transition">Book a Consultation</a>
            <a href="#benefits" class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-slate-900/60 px-7 py-3.5 text-base font-semibold text-white hover:border-[#1891FF] hover:text-[#1891FF] transition">Explore Features</a>
          </div>
          <div class="flex flex-wrap gap-5 text-sm text-slate-300 font-medium">
            <span>✓ No obligation</span>
            <span>✓ 60-min session</span>
            <span>✓ Expert-led roadmap</span>
          </div>
        </div>

        <div class="reveal-right finance-image-wrap">
            <img src="../assets/images/testing.png" alt="Finance dashboard preview" />
        </div>
      </div>
    </div>
  </section>

  <section id="what-is-finance" class="section-py" style="background:#F8FBFF;">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        
        <!-- Left: Pro-Level HTML Infographic -->
        <div class="reveal-left relative h-[450px] w-full flex items-center justify-center">
          
          <style>
            @keyframes spin-slow {
              from { transform: translate(-50%, -50%) rotate(0deg); }
              to { transform: translate(-50%, -50%) rotate(360deg); }
            }
            @keyframes spin-reverse {
              from { transform: rotate(0deg); }
              to { transform: rotate(-360deg); }
            }
            @keyframes float-1 {
              0%, 100% { transform: translateY(0px); }
              50% { transform: translateY(-15px); }
            }
            @keyframes float-2 {
              0%, 100% { transform: translateY(0px); }
              50% { transform: translateY(-20px); }
            }
            @keyframes float-3 {
              0%, 100% { transform: translateY(0px); }
              50% { transform: translateY(-10px); }
            }
            @keyframes stroke-dash {
              to { stroke-dashoffset: -24; }
            }
          </style>

          <!-- Decorative Background Glow -->
          <div class="absolute inset-0 bg-[#1891FF]/10 rounded-full blur-[100px] z-0 transform scale-125"></div>
          
          <!-- Connecting Lines SVG -->
          <svg class="absolute inset-0 w-full h-full z-10 opacity-60 pointer-events-none" viewBox="0 0 500 450">
            <!-- Center to Top Left -->
            <path d="M250,225 L120,80" stroke="#1891FF" stroke-width="2" stroke-dasharray="6 6" style="animation: stroke-dash 20s linear infinite;" />
            <!-- Center to Top Right -->
            <path d="M250,225 L395,115" stroke="#10B981" stroke-width="2" stroke-dasharray="6 6" style="animation: stroke-dash 20s linear infinite;" />
            <!-- Center to Bottom Left -->
            <path d="M250,225 L136,350" stroke="#8B5CF6" stroke-width="2" stroke-dasharray="6 6" style="animation: stroke-dash 20s linear infinite;" />
            
            <!-- Orbital Rings -->
            <circle cx="250" cy="225" r="140" fill="none" stroke="#e2edf8" stroke-width="1.5" />
            <circle cx="250" cy="225" r="190" fill="none" stroke="#e2edf8" stroke-width="1.5" stroke-dasharray="4 8" />
          </svg>

          <!-- Central Hub: Finance Core -->
          <div class="absolute z-20 top-1/2 left-1/2" style="animation: spin-slow 30s linear infinite;">
            <div class="relative w-32 h-32 bg-gradient-to-tr from-[#1891FF] to-[#0B6BD8] rounded-[2rem] shadow-[0_20px_50px_rgba(24,145,255,0.4)] flex items-center justify-center border-4 border-white">
              <!-- Inner inverse rotation to keep icon upright -->
              <div class="text-white" style="animation: spin-reverse 30s linear infinite;">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"></path></svg>
              </div>
            </div>
          </div>
          <!-- Center Label (Static, so kept outside the spinning container) -->
          <div class="absolute z-30 top-1/2 left-1/2 transform -translate-x-1/2 translate-y-[100px] whitespace-nowrap font-black text-[#0D1B2A] text-[15px] bg-white/90 backdrop-blur-sm px-5 py-2 rounded-full border border-gray-100 shadow-lg">
            Dynamics 365 Core
          </div>

          <!-- Orbiting Node 1: Analytics -->
          <div class="absolute z-30 top-[10%] left-[5%]" style="animation: float-1 4s ease-in-out infinite;">
            <div class="bg-white/90 backdrop-blur-xl border border-gray-100 p-4 rounded-2xl shadow-xl flex items-center gap-4 w-48 hover:scale-105 transition-transform duration-300">
              <div class="w-11 h-11 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0 shadow-inner">
                <svg class="w-5 h-5 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
              </div>
              <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Real-time</p>
                <p class="text-sm font-black text-[#0D1B2A]">Analytics</p>
              </div>
            </div>
          </div>

          <!-- Orbiting Node 2: Automation -->
          <div class="absolute z-30 top-[18%] right-[2%]" style="animation: float-2 5s ease-in-out infinite 0.5s;">
            <div class="bg-white/90 backdrop-blur-xl border border-gray-100 p-4 rounded-2xl shadow-xl flex items-center gap-4 w-48 hover:scale-105 transition-transform duration-300">
              <div class="w-11 h-11 rounded-full bg-green-50 flex items-center justify-center flex-shrink-0 shadow-inner">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
              </div>
              <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Workflow</p>
                <p class="text-sm font-black text-[#0D1B2A]">Automation</p>
              </div>
            </div>
          </div>

          <!-- Orbiting Node 3: Security -->
          <div class="absolute z-30 bottom-[15%] left-[8%]" style="animation: float-3 4.5s ease-in-out infinite 1s;">
            <div class="bg-white/90 backdrop-blur-xl border border-gray-100 p-4 rounded-2xl shadow-xl flex items-center gap-4 w-48 hover:scale-105 transition-transform duration-300">
              <div class="w-11 h-11 rounded-full bg-purple-50 flex items-center justify-center flex-shrink-0 shadow-inner">
                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
              </div>
              <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Enterprise</p>
                <p class="text-sm font-black text-[#0D1B2A]">Security</p>
              </div>
            </div>
          </div>

        </div>

        <!-- Right: Content -->
        <div class="reveal-right">
          <h2 class="text-3xl md:text-4xl font-black text-[#2e3b5e] mb-5">What is Dynamics 365 Finance?</h2>
          <p class="text-[#4A5568] leading-8 mb-6 text-lg">
            Microsoft Dynamics 365 Finance is a powerful cloud-based ERP solution to manage, maintain, and resolve complex financial issues of an organization. Microsoft has designed this tool so perfectly that it helps businesses grow while eliminating financial redundancies from the system.
          </p>
          
          <h3 class="text-lg font-bold text-[#0D1B2A] mb-4">Dynamics 365 Finance offers you:</h3>
          
          <ul class="flex flex-col gap-3">
            <li class="flex items-center gap-3 bg-[#f3f9f6] text-[#4A5568] px-5 py-3.5 rounded-full font-medium border border-[#e5f3eb]">
              <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
              Advanced analytics and reporting
            </li>
            <li class="flex items-center gap-3 bg-[#f3f9f6] text-[#4A5568] px-5 py-3.5 rounded-full font-medium border border-[#e5f3eb]">
              <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
              Compliance with industry standards
            </li>
            <li class="flex items-center gap-3 bg-[#f3f9f6] text-[#4A5568] px-5 py-3.5 rounded-full font-medium border border-[#e5f3eb]">
              <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
              Invoicing and billing
            </li>
            <li class="flex items-center gap-3 bg-[#f3f9f6] text-[#4A5568] px-5 py-3.5 rounded-full font-medium border border-[#e5f3eb]">
              <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
              Cost Accounting
            </li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  <section id="finance-modules" class="section-py bg-white">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-12">
        <h2 class="text-3xl md:text-4xl font-black text-[#303b5b] mb-4">Dynamics 365 Finance Modules: Get Everything Simplified</h2>
        <p class="text-[#4A5568] max-w-3xl mx-auto leading-8 text-lg">
          Microsoft Dynamics 365 Finance resolves the financial queries of the organization and gives a boost to simplify different operations of the business with different modules. Some of its modules are:
        </p>
      </div>

      <div class="flex flex-col lg:flex-row gap-0 border border-[#f0f4f8] rounded-xl overflow-hidden reveal shadow-sm">
        
        <!-- Tabs Sidebar -->
        <div class="lg:w-1/3 flex flex-col bg-[#F9FBFC] border-r border-[#f0f4f8]">
          <button class="d365-tab-btn active text-left px-8 py-5 font-semibold text-[#1891FF] bg-white border-b border-[#f0f4f8] transition relative" data-target="tab-core-finance">
            Core Finance
            <div class="absolute right-0 top-0 bottom-0 w-1 bg-[#1891FF] hidden lg:block tab-indicator"></div>
          </button>
          <button class="d365-tab-btn text-left px-8 py-5 font-semibold text-[#303b5b] hover:bg-white hover:text-[#1891FF] border-b border-[#f0f4f8] transition relative" data-target="tab-budgeting">
            Budgeting and Forecasting
            <div class="absolute right-0 top-0 bottom-0 w-1 bg-[#1891FF] hidden lg:block tab-indicator opacity-0"></div>
          </button>
          <button class="d365-tab-btn text-left px-8 py-5 font-semibold text-[#303b5b] hover:bg-white hover:text-[#1891FF] border-b border-[#f0f4f8] transition relative" data-target="tab-cost-management">
            Cost Management
            <div class="absolute right-0 top-0 bottom-0 w-1 bg-[#1891FF] hidden lg:block tab-indicator opacity-0"></div>
          </button>
          <button class="d365-tab-btn text-left px-8 py-5 font-semibold text-[#303b5b] hover:bg-white hover:text-[#1891FF] border-b border-[#f0f4f8] transition relative" data-target="tab-reporting">
            Financial Reporting and Analysis
            <div class="absolute right-0 top-0 bottom-0 w-1 bg-[#1891FF] hidden lg:block tab-indicator opacity-0"></div>
          </button>
          <button class="d365-tab-btn text-left px-8 py-5 font-semibold text-[#303b5b] hover:bg-white hover:text-[#1891FF] transition relative" data-target="tab-advanced">
            Advanced Modules
            <div class="absolute right-0 top-0 bottom-0 w-1 bg-[#1891FF] hidden lg:block tab-indicator opacity-0"></div>
          </button>
        </div>

        <!-- Tabs Content -->
        <div class="lg:w-2/3 bg-[#F9FBFC] p-8 lg:p-12">
          
          <!-- Tab 1: Core Finance -->
          <div id="tab-core-finance" class="d365-tab-content block">
            <div class="grid md:grid-cols-2 gap-x-8 gap-y-10">
              
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">General Ledger</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Manage different accounts, track transactions, maintain financial records, and build financial reports.</p>
                </div>
              </div>

              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Accounts Receivable</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Create tax invoices, maintain a balance sheet, track customer invoices, and manage incoming payments.</p>
                </div>
              </div>

              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Accounts Payable</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Manage vendor invoices, automate the invoice approval journal, and build payment workflows.</p>
                </div>
              </div>

              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Fixed Assets</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Maintain resources and track the assets of the organization, including machines, land, and inventory.</p>
                </div>
              </div>

              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Bank and Cash Management</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Maintain bank accounts, forecast cash flow, reconcile bank statements, and generate reports.</p>
                </div>
              </div>

              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Credit and Collections</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Manage customer credit, control sales flow, get a centralized view of accounts, and perform the collection generation process.</p>
                </div>
              </div>

            </div>
          </div>

          <!-- Tab 2: Budgeting -->
          <div id="tab-budgeting" class="d365-tab-content hidden">
            <div class="grid md:grid-cols-2 gap-x-8 gap-y-10">
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Budget Control</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Configure and manage budget registers, allocate funds efficiently, and ensure expenditures align with corporate goals.</p>
                </div>
              </div>
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Cash Flow Forecasting</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Predict future liquidity requirements using historical data and outstanding transactions to make informed investments.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Tab 3: Cost Management -->
          <div id="tab-cost-management" class="d365-tab-content hidden">
            <div class="grid md:grid-cols-2 gap-x-8 gap-y-10">
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Cost Accounting</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Analyze operational costs with multiple valuation methods, distributing indirect costs across products and services.</p>
                </div>
              </div>
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Inventory Costing</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Track real-time inventory valuation using FIFO, LIFO, or weighted average methodologies for precise profit margin analysis.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Tab 4: Financial Reporting -->
          <div id="tab-reporting" class="d365-tab-content hidden">
            <div class="grid md:grid-cols-2 gap-x-8 gap-y-10">
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Financial Reporter</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Create, maintain, and view customizable financial statements matching complex global accounting requirements.</p>
                </div>
              </div>
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Power BI Integration</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Embed rich, interactive Power BI dashboards directly into your workspaces for advanced drill-down analytics.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Tab 5: Advanced Modules -->
          <div id="tab-advanced" class="d365-tab-content hidden">
            <div class="grid md:grid-cols-2 gap-x-8 gap-y-10">
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Project Management & Accounting</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Track project costs, generate accurate client billing, and recognize revenue at specific milestones.</p>
                </div>
              </div>
              <div class="flex gap-4">
                <svg class="w-6 h-6 text-[#1891FF] flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <div>
                  <h4 class="font-bold text-[#303b5b] mb-2 text-lg">Revenue Recognition</h4>
                  <p class="text-[#64748B] leading-relaxed text-sm">Automate adherence to accounting standards (like ASC 606 and IFRS 15) for recurring contracts and bundled services.</p>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- Inline Script for Tab Navigation -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const tabBtns = document.querySelectorAll('.d365-tab-btn');
      const tabContents = document.querySelectorAll('.d365-tab-content');

      tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          // Reset all buttons
          tabBtns.forEach(b => {
            b.classList.remove('bg-white', 'text-[#1891FF]', 'active');
            b.classList.add('text-[#303b5b]');
            const indicator = b.querySelector('.tab-indicator');
            if(indicator) indicator.classList.add('opacity-0');
          });

          // Activate clicked button
          btn.classList.add('bg-white', 'text-[#1891FF]', 'active');
          btn.classList.remove('text-[#303b5b]');
          const activeIndicator = btn.querySelector('.tab-indicator');
          if(activeIndicator) activeIndicator.classList.remove('opacity-0');

          // Hide all content
          tabContents.forEach(content => {
            content.classList.add('hidden');
            content.classList.remove('block');
          });

          // Show target content
          const targetId = btn.getAttribute('data-target');
          const targetContent = document.getElementById(targetId);
          if (targetContent) {
            targetContent.classList.remove('hidden');
            targetContent.classList.add('block');
          }
        });
      });
    });
  </script>

  <!-- AI-Powered Finance Section -->
  <section id="ai-finance" class="py-20 bg-[#0B1120] relative overflow-hidden">
    <!-- Background accents -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#1891FF] rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
      
      <!-- Section Header -->
      <div class="text-center reveal mb-16 max-w-4xl mx-auto">
        <div class="inline-block px-4 py-1.5 rounded-full border border-[#1891FF]/30 bg-[#1891FF]/10 text-[#8ec8ff] text-sm font-semibold mb-6 shadow-[0_0_15px_rgba(24,145,255,0.2)]">
          AI-Powered Finance
        </div>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-6">Work Smarter With Microsoft Copilot</h2>
        <p class="text-blue-100/70 leading-8 text-lg">
          Generative AI is built into Dynamics 365 Finance — turning complex financial analysis and routine admin into a few seconds of conversation.
        </p>
      </div>

      <!-- Features Grid -->
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Card 1 -->
        <div class="bg-[#111827]/80 border border-white/5 rounded-2xl p-8 hover:bg-[#1f2937]/80 hover:border-[#1891FF]/30 transition-all duration-300 group reveal">
          <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Automated Reconciliations</h3>
          <p class="text-blue-100/60 leading-relaxed text-sm">Instantly match thousands of transactions. Copilot flags anomalies, identifies missing entries, and drafts reconciliation reports in plain language.</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-[#111827]/80 border border-white/5 rounded-2xl p-8 hover:bg-[#1f2937]/80 hover:border-[#1891FF]/30 transition-all duration-300 group reveal" style="transition-delay: 100ms;">
          <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Predictive Cash Flow</h3>
          <p class="text-blue-100/60 leading-relaxed text-sm">Forecast cash flow with AI models. Predict when customers will pay, anticipate cash shortages, and get recommendations for working capital.</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-[#111827]/80 border border-white/5 rounded-2xl p-8 hover:bg-[#1f2937]/80 hover:border-[#1891FF]/30 transition-all duration-300 group reveal" style="transition-delay: 200ms;">
          <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Intelligent Collections</h3>
          <p class="text-blue-100/60 leading-relaxed text-sm">Prioritize your collections process. AI analyzes customer payment history and suggests the best communication strategies and times to reach out.</p>
        </div>

        <!-- Card 4 -->
        <div class="bg-[#111827]/80 border border-white/5 rounded-2xl p-8 hover:bg-[#1f2937]/80 hover:border-[#1891FF]/30 transition-all duration-300 group reveal">
          <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Smart Expense Management</h3>
          <p class="text-blue-100/60 leading-relaxed text-sm">Automate expense reporting. Copilot scans receipts, extracts data, and automatically flags out-of-policy expenses for quick manager review.</p>
        </div>

        <!-- Card 5 -->
        <div class="bg-[#111827]/80 border border-white/5 rounded-2xl p-8 hover:bg-[#1f2937]/80 hover:border-[#1891FF]/30 transition-all duration-300 group reveal" style="transition-delay: 100ms;">
          <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Generative Financial Insights</h3>
          <p class="text-blue-100/60 leading-relaxed text-sm">Ask questions about your financial data in natural language. Copilot generates summaries, charts, and actionable insights instantly.</p>
        </div>

        <!-- Card 6 -->
        <div class="bg-[#111827]/80 border border-white/5 rounded-2xl p-8 hover:bg-[#1f2937]/80 hover:border-[#1891FF]/30 transition-all duration-300 group reveal" style="transition-delay: 200ms;">
          <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Budget Proposal Automation</h3>
          <p class="text-blue-100/60 leading-relaxed text-sm">Streamline your budgeting process. AI analyzes historical data and market trends to propose accurate budgets and forecast future spending.</p>
        </div>

      </div>

      <!-- CTA Button -->
      <div class="text-center mt-16 reveal">
        <a href="../contact.php" class="inline-flex items-center justify-center rounded-full bg-[#1891FF] px-8 py-3.5 text-base font-semibold text-white hover:bg-[#0B6BD8] transition shadow-[0_0_20px_rgba(24,145,255,0.4)] hover:shadow-[0_0_30px_rgba(24,145,255,0.6)]">
          See Copilot in a Live Demo &rarr;
        </a>
      </div>

    </div>
  </section>

  <section id="right-solution" class="section-py bg-white border-t border-[#f0f4f8]">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center reveal mb-16">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-[#303b5b]">Is Dynamics 365 Finance the right solution for you?</h2>
      </div>
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <div class="reveal-left">
          <p class="text-[#4A5568] leading-8 text-lg mb-8"><strong class="text-[#1891FF] font-semibold">Implementing Dynamics 365 Finance</strong> in a business totally depends on the requirements. However, some of the core factors are given below that can help you understand whether Microsoft Dynamics 365 for Finance is built for you or not.</p>
          <div class="space-y-6">
            <p class="text-[#4A5568] leading-7"><strong class="text-[#303b5b] font-bold">Organization Size:</strong> If your business has 250+ users and has complex financial operations, you can go with Dynamics 365 Finance. It is scalable for thousands of users and can process thousands of financial transactions with ease.</p>
            <p class="text-[#4A5568] leading-7"><strong class="text-[#303b5b] font-bold">Core Capabilities:</strong> If you require advanced financial capabilities to streamline the financial operations of your business, you can go for it. This isn’t a complete ERP solution like <strong class="text-[#1891FF] font-semibold">Dynamics 365 Business Central</strong>, as it is specifically built to manage financial operations.</p>
            <p class="text-[#4A5568] leading-7"><strong class="text-[#303b5b] font-bold">Comes with Advanced Features:</strong> Dynamics 365 Finance comes with modern functionality for reporting, data analysis, tax compliance, and adapting to changing business requirements.</p>
            <p class="text-[#4A5568] leading-7"><strong class="text-[#303b5b] font-bold">Best for Global Business:</strong> If you are a multinational business with various working locations around the globe and have to deal in different currencies, Microsoft Dynamics 365 Finance is perfect for you.</p>
          </div>
        </div>
        <div class="reveal-right flex justify-center lg:justify-end">
          <img src="../assets/images/right-solution.png" alt="Dynamics 365 Finance Abstract Graphic" class="w-full max-w-[500px] object-contain drop-shadow-xl hover:scale-105 transition-transform duration-700" />
        </div>
      </div>
    </div>
  </section>

  <section id="pricing" class="section-py bg-[#F8FBFF] border-t border-[#f0f4f8]">
    <div class="max-w-7xl mx-auto px-6">
      
      <!-- Section Header -->
      <div class="text-center reveal mb-16 max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-[#303b5b] mb-6">Dynamics 365 Finance Pricing and Licensing</h2>
        <p class="text-[#4A5568] leading-8 text-lg">
          After the split-up of Dynamics 365 Finance and Operations, Microsoft priced Dynamics 365 Finance and <strong class="text-[#1891FF] font-semibold">Dynamics 365 Supply Chain</strong> at the same level. Microsoft has simplified the licensing of Dynamics 365 Finance with 4 different plans.
        </p>
      </div>

      <!-- Pricing Cards Grid -->
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 xl:gap-8 items-start">
        
        <!-- Card 1: Team Member -->
        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col relative reveal h-full">
          <div class="p-8 border-b border-gray-50 bg-gray-50/50 rounded-t-2xl">
            <h3 class="text-xl font-bold text-[#303b5b] mb-2">Team Member</h3>
            <div class="flex items-baseline gap-2 mb-2 mt-4">
              <span class="text-4xl font-black text-[#1891FF]">$8</span>
            </div>
            <p class="text-sm text-[#64748B] font-medium">per user/month</p>
          </div>
          <div class="p-8 flex-grow">
            <ul class="space-y-4">
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Create and approve budgets</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Update existing budget plans</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Check account payable data</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Check account receivable data</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Card 2: Operational Activity -->
        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col relative reveal h-full" style="transition-delay: 100ms;">
          <div class="p-8 border-b border-gray-50 bg-gray-50/50 rounded-t-2xl">
            <h3 class="text-xl font-bold text-[#303b5b] mb-2">Operational Activity</h3>
            <div class="flex items-baseline gap-2 mb-2 mt-4">
              <span class="text-4xl font-black text-[#1891FF]">$50</span>
            </div>
            <p class="text-sm text-[#64748B] font-medium">per user/month</p>
          </div>
          <div class="p-8 flex-grow">
            <ul class="space-y-4">
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Monitor financial performance</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Review operational performance</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Approve departmental budgets</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Responds to budget inquiries</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Document budget events</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Card 3: Finance (Highlighted) -->
        <div class="bg-gradient-to-b from-[#1891FF] to-[#0B6BD8] rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative reveal lg:transform lg:scale-105 z-10 h-full" style="transition-delay: 200ms;">
          <!-- Popular Badge -->
          <div class="absolute -top-4 left-0 right-0 flex justify-center">
             <span class="bg-amber-400 text-amber-900 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">Most Popular</span>
          </div>
          <div class="p-8 border-b border-blue-400/30">
            <h3 class="text-xl font-bold text-white mb-2">Finance</h3>
            <div class="flex items-baseline gap-2 mb-2 mt-4">
              <span class="text-4xl font-black text-white">$210</span>
            </div>
            <p class="text-sm text-blue-100 font-medium">per user/month</p>
          </div>
          <div class="p-8 flex-grow">
            <ul class="space-y-4">
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-white mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-white text-sm leading-6">All features of Operational Activity</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-white mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-white text-sm leading-6">Review accounting operations</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-white mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-white text-sm leading-6">Manage document vendor invoice</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-white mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-white text-sm leading-6">Manage in-house and external auditors</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-white mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-white text-sm leading-6">Manage taxable documentation</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Card 4: Finance Premium -->
        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col relative reveal h-full" style="transition-delay: 300ms;">
          <div class="p-8 border-b border-gray-50 bg-gray-50/50 rounded-t-2xl">
            <h3 class="text-xl font-bold text-[#303b5b] mb-2">Finance Premium</h3>
            <div class="flex items-baseline gap-2 mb-2 mt-4">
              <span class="text-4xl font-black text-[#1891FF]">$300</span>
            </div>
            <p class="text-sm text-[#64748B] font-medium">per user/month</p>
          </div>
          <div class="p-8 flex-grow">
            <ul class="space-y-4">
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">All features of Finance</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Admin access to monitor everything</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Manage treasury events</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Review all accounting process</span>
              </li>
              <li class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-[#4A5568] text-sm leading-6">Review collection process</span>
              </li>
            </ul>
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="py-16 relative overflow-hidden" style="background: linear-gradient(135deg, #4A3A79 0%, #1c529e 100%);">
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: linear-gradient(rgba(255, 255, 255, 0.4) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.4) 1px, transparent 1px); background-size: 60px 60px;"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="grid md:grid-cols-2 items-center gap-10">
        <div class="reveal-right text-center md:text-left py-12 md:py-16">
          <h2 class="text-3xl md:text-4xl lg:text-[2.5rem] leading-tight font-black text-white mb-5">Switch to Microsoft Dynamics 365 Finance</h2>
          <h3 class="text-xl md:text-2xl font-bold text-[#8ec8ff] mb-4">Get 100% Visibility Across Processes and Maximize Business Profitability.</h3>
          <p class="text-blue-100/90 leading-7 text-lg mb-8">Modernize your entire business with a set of advanced tools and capabilities to streamline different financial operations.</p>
          <a href="#contact" class="inline-flex items-center justify-center rounded px-8 py-3.5 text-base font-bold text-[#1c529e] bg-white hover:bg-gray-50 transition shadow-lg hover:shadow-xl hover:-translate-y-1">Connect with our Expert</a>
        </div>
        <div class="flex justify-center md:justify-center -mb-16">
          <img src="../assets/images/mascot/finance_cta_mascot.png" alt="Switch to Dynamics 365 Finance" class="w-full max-w-[420px] drop-shadow-2xl object-contain relative z-20" style="transform: translateY(16px);" />
        </div>
      </div>
    </div>
  </section>

  <section id="why-choose-us" class="section-py bg-white border-t border-[#f0f4f8]">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
        <div class="reveal-left">
          <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-[#303b5b] mb-6">Why are Businesses choosing Nevas Technologies over others?</h2>
          <p class="text-[#4A5568] leading-8 text-lg">Partner with Nevas Technologies to get access to a team of certified technical consultants who will guide us on the path of successful <strong class="text-[#1891FF] font-semibold">Dynamics 365 implementation</strong>. Also, we will empower you to build a global market presence and optimize your financial processes for maximum business growth.</p>
        </div>
        <div class="reveal-right flex justify-center lg:justify-end relative">
           <img src="../assets/images/logo.png" alt="Nevas Technologies Logo" class="w-full max-w-[300px] lg:max-w-[350px] object-contain drop-shadow-md hover:scale-105 transition-transform duration-700 relative z-10" />
           <div class="absolute inset-0 bg-[#f8fbff] rounded-full blur-3xl opacity-70 z-0 transform scale-150"></div>
        </div>
      </div>
      <div class="grid md:grid-cols-2 gap-x-12 gap-y-12">
        <div class="flex gap-6 reveal">
          <div class="flex-shrink-0 w-16 h-16 bg-[#F0F8FF] rounded-2xl flex items-center justify-center">
            <svg class="w-8 h-8 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-[#303b5b] mb-3">Proven Track Record</h3>
            <p class="text-[#4A5568] leading-7">We have a proven track record of implementing the <strong class="text-[#1891FF] font-semibold">Dynamics 365 solution</strong> in more than 350 global businesses. Our extensive Dynamics 365 Finance implementation methodology has helped us reach diverse industries.</p>
          </div>
        </div>
        <div class="flex gap-6 reveal" style="transition-delay: 100ms;">
          <div class="flex-shrink-0 w-16 h-16 bg-[#F0F8FF] rounded-2xl flex items-center justify-center">
            <svg class="w-8 h-8 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-[#303b5b] mb-3">Personalized Approach</h3>
            <p class="text-[#4A5568] leading-7">Once you contact us, we will understand your business requirements, goals, and challenges to offer you a personalized solution that perfectly aligns with your unique business.</p>
          </div>
        </div>
        <div class="flex gap-6 reveal">
          <div class="flex-shrink-0 w-16 h-16 bg-[#F0F8FF] rounded-2xl flex items-center justify-center">
            <svg class="w-8 h-8 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-[#303b5b] mb-3">Agile Support System</h3>
            <p class="text-[#4A5568] leading-7">Nevas Technologies is available for you before and after the implementation so that your business runs smoothly even in hard times. We will offer support, maintenance, and optimization services.</p>
          </div>
        </div>
        <div class="flex gap-6 reveal" style="transition-delay: 100ms;">
          <div class="flex-shrink-0 w-16 h-16 bg-[#F0F8FF] rounded-2xl flex items-center justify-center">
            <svg class="w-8 h-8 text-[#1891FF]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-[#303b5b] mb-3">Global Infrastructure</h3>
            <p class="text-[#4A5568] leading-7">We are well versed in the infrastructure needed to offer reliable services, whether remote or on-site. Our 24x7 global support is always available by your side, following global compliances.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="../assets/js/script.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
      const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      reveals.forEach(el => obs.observe(el));
    });
  </script>
</body>
</html>
