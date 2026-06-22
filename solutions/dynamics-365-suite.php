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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dynamics 365 Solutions | Nevas Technologies</title>
  <meta name="description"
    content="Explore Nevas Technologies' Microsoft Dynamics 365 solutions — Finance, Supply Chain, Sales, Business Central and AI Copilot — built for measurable ROI.">
  <style>
    :root {
      --navy-950: #060c16;
      --navy-900: #0a1424;
      --navy-850: #0c1a30;
      --navy-800: #0f2138;
      --navy-700: #163459;
      --blue-700: #1957cc;
      --blue-600: #2569e8;
      --blue-500: #2f80ff;
      --blue-450: #4a8eff;
      --blue-400: #5b9dff;
      --blue-100: #dce9ff;
      --blue-50: #eef5ff;
      --purple-500: #7c6cf2;
      --red-500: #ef4444;
      --red-600: #dc2626;
      --red-100: #fde2e2;
      --green-500: #16a34a;
      --ink: #0d1626;
      --slate-700: #3a4658;
      --slate-600: #5b6b80;
      --slate-500: #7b8aa0;
      --border: #e7ecf5;
      --bg-alt: #f3f7fc;
      --white: #ffffff;
      --radius-lg: 22px;
      --radius-md: 14px;
      --radius-pill: 999px;
      --shadow-card: 0 10px 30px -12px rgba(15, 35, 75, 0.14);
      --shadow-card-hover: 0 18px 40px -14px rgba(15, 35, 75, 0.22);
      --ease: cubic-bezier(.22, .85, .32, 1);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      color: var(--ink);
      background: var(--white);
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    img,
    svg {
      display: block;
      max-width: 100%;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    ul {
      margin: 0;
      padding: 0;
      list-style: none;
    }

    button {
      font-family: inherit;
      cursor: pointer;
    }

    h1,
    h2,
    h3,
    h4,
    p {
      margin: 0;
    }

    .wrap {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px;
    }

    section {
      position: relative;
    }

    /* ---------- utility ---------- */
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .02em;
      padding: 7px 16px;
      border-radius: var(--radius-pill);
      margin-bottom: 18px;
    }

    .eyebrow.blue {
      background: var(--blue-50);
      color: var(--blue-600);
    }

    .eyebrow.red {
      background: var(--red-100);
      color: var(--red-600);
    }

    .eyebrow.onDark {
      background: rgba(255, 255, 255, 0.08);
      color: var(--blue-400);
      border: 1px solid rgba(91, 157, 255, 0.35);
    }

    .section-head {
      max-width: 680px;
      margin: 0 auto 56px;
      text-align: center;
    }

    .section-head h2 {
      font-size: 38px;
      font-weight: 800;
      line-height: 1.18;
      letter-spacing: -.015em;
      color: var(--ink);
    }

    .section-head p {
      margin-top: 14px;
      font-size: 17px;
      line-height: 1.6;
      color: var(--slate-600);
    }

    .section-head.left {
      margin: 0 0 44px;
      text-align: left;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-weight: 700;
      font-size: 15px;
      border-radius: var(--radius-pill);
      padding: 15px 26px;
      border: 1px solid transparent;
      white-space: nowrap;
      transition: transform .25s var(--ease), box-shadow .25s var(--ease), background .25s var(--ease), color .25s var(--ease), border-color .25s var(--ease);
    }

    .btn svg {
      width: 16px;
      height: 16px;
      transition: transform .25s var(--ease);
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--blue-500), var(--blue-700));
      color: #fff;
      box-shadow: 0 12px 26px -10px rgba(47, 128, 255, 0.55);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 16px 32px -10px rgba(47, 128, 255, 0.65);
    }

    .btn-primary:hover svg {
      transform: translateX(3px);
    }

    .btn-outline-dark {
      background: transparent;
      border-color: rgba(255, 255, 255, 0.3);
      color: #fff;
    }

    .btn-outline-dark:hover {
      background: rgba(255, 255, 255, 0.08);
      border-color: rgba(255, 255, 255, 0.55);
    }

    .btn-outline-light {
      background: #fff;
      border-color: var(--border);
      color: var(--ink);
    }

    .btn-outline-light:hover {
      border-color: var(--blue-500);
      color: var(--blue-600);
      transform: translateY(-2px);
    }

    .pill-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 700;
      font-size: 14.5px;
      color: var(--blue-600);
    }

    .pill-link svg {
      width: 15px;
      height: 15px;
      transition: transform .25s var(--ease);
    }

    .pill-link:hover svg {
      transform: translateX(3px);
    }

    /* reveal animation */
    .reveal {
      opacity: 0;
      transform: translateY(26px);
      transition: opacity .7s var(--ease), transform .7s var(--ease);
    }

    .reveal.in {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal-scale {
      opacity: 0;
      transform: scale(.94);
      transition: opacity .7s var(--ease), transform .7s var(--ease);
    }

    .reveal-scale.in {
      opacity: 1;
      transform: scale(1);
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }

      .reveal,
      .reveal-scale,
      .float-chip,
      .pulse-core,
      .orbit-ring {
        transition: none !important;
        animation: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
    }

    /* ================= HEADER ================= */
    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 200;
      padding: 18px 0;
      transition: background .35s var(--ease), box-shadow .35s var(--ease), padding .35s var(--ease);
    }

    header .wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo {
      display: flex;
      flex-direction: column;
      line-height: 1;
    }

    .logo .name {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: .04em;
      color: #fff;
    }

    .logo .sub {
      font-size: 9.5px;
      letter-spacing: .18em;
      color: rgba(255, 255, 255, 0.65);
      margin-top: 2px;
    }

    nav.main-nav {
      display: flex;
      align-items: center;
      gap: 34px;
    }

    nav.main-nav a {
      font-size: 14.5px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.85);
      display: flex;
      align-items: center;
      gap: 4px;
      transition: color .2s;
    }

    nav.main-nav a:hover {
      color: #fff;
    }

    nav.main-nav a.active {
      color: #fff;
    }

    nav.main-nav svg {
      width: 13px;
      height: 13px;
    }

    .header-cta {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .header-cta .btn {
      padding: 12px 22px;
      font-size: 14px;
    }

    .menu-toggle {
      display: none;
      background: none;
      border: none;
      padding: 6px;
      color: #fff;
    }

    .menu-toggle svg {
      width: 26px;
      height: 26px;
    }

    header.scrolled {
      background: rgba(8, 15, 28, 0.86);
      backdrop-filter: blur(14px);
      box-shadow: 0 8px 26px -14px rgba(0, 0, 0, 0.4);
      padding: 13px 0;
    }

    /* ================= HERO ================= */
    .hero {
      background: radial-gradient(ellipse 90% 70% at 75% 8%, #143560 0%, var(--navy-900) 48%, var(--navy-950) 100%);
      padding: 158px 0 110px;
      color: #fff;
      overflow: hidden;
    }

    .hero .wrap {
      position: relative;
      display: grid;
      grid-template-columns: 1.05fr .95fr;
      gap: 30px;
      align-items: center;
      z-index: 2;
    }

    .hero-copy h1 {
      font-size: 50px;
      font-weight: 800;
      line-height: 1.14;
      letter-spacing: -.02em;
    }

    .hero-copy h1 .grad {
      background: linear-gradient(95deg, #5b9dff, #9c8cf7);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero-copy p.lead {
      margin-top: 22px;
      font-size: 18px;
      line-height: 1.65;
      color: rgba(229, 236, 247, 0.82);
      max-width: 540px;
    }

    .hero-actions {
      display: flex;
      gap: 14px;
      margin-top: 34px;
      flex-wrap: wrap;
    }

    .trust-row {
      display: flex;
      gap: 26px;
      margin-top: 36px;
      flex-wrap: wrap;
    }

    .trust-row span {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13.5px;
      color: rgba(229, 236, 247, 0.78);
      font-weight: 600;
    }

    .trust-row svg {
      width: 16px;
      height: 16px;
      color: #34d399;
      flex-shrink: 0;
    }

    /* hero graphic */
    
    .hero-graphic {
      position: relative;
      height: 480px;
    }

    .core {
      position: absolute;
      top: 30%;
      left: 37%;
      width: 128px;
      height: 128px;
    }
    .core img{
      width: 200px;
      height: 200px;
    }

    @keyframes pulseCore {

      0%,
      100% {
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.12) inset, 0 30px 70px -10px rgba(60, 110, 255, 0.55);
      }

      50% {
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.2) inset, 0 30px 90px -6px rgba(90, 140, 255, 0.75);
      }
    }

    .orbit-ring {
      position: absolute;
      top: 50%;
      left: 50%;
      border: 1px dashed rgba(120, 160, 255, 0.28);
      border-radius: 50%;
      transform: translate(-50%, -50%);
    }

    .orbit-ring.r1 {
      width: 300px;
      height: 300px;
      animation: spin 60s linear infinite;
    }

    .orbit-ring.r2 {
      width: 420px;
      height: 420px;
      animation: spin 90s linear infinite reverse;
    }

    @keyframes spin {
      from {
        transform: translate(-50%, -50%) rotate(0);
      }

      to {
        transform: translate(-50%, -50%) rotate(360deg);
      }
    }

    .float-chip {
      position: absolute;
      display: flex;
      align-items: center;
      gap: 9px;
      background: rgba(16, 28, 48, 0.75);
      border: 1px solid rgba(120, 160, 255, 0.28);
      backdrop-filter: blur(6px);
      padding: 10px 14px;
      border-radius: 13px;
      font-size: 12.5px;
      font-weight: 700;
      color: #eaf1ff;
      box-shadow: 0 14px 30px -10px rgba(0, 0, 0, 0.5);
      animation: floaty 6s ease-in-out infinite;
    }

    .float-chip img {
      width: 30px;
      height: 30px;
      color: #7fb2ff;
      flex-shrink: 0;
    }

    .float-chip.c1 {
      top: 10%;
      left: 6%;
      animation-delay: 0s;
    }

    .float-chip.c2 {
      top: 2%;
      right: 33%;
      animation-delay: .6s;
    }

    .float-chip.c3 {
      top: 36%;
      left: -2%;
      animation-delay: 1.2s;
    }

    .float-chip.c4 {
      top: 15%;
      left: 75%;
      animation-delay: 1.8s;
    }

    .float-chip.c5 {
      bottom: 52%;
      left: 83%;
      animation-delay: 2.4s;
    }

    .float-chip.c6 {
      bottom: -1%;
      right: 35%;
      animation-delay: 3s;
    }


    .float-chip.c7 {
      bottom: 5%;
      right: 70%;
      animation-delay: 3s;
    }

    .float-chip.c8 {
      bottom: 30%;
      right: 85%;
      animation-delay: 3s;
    }

    .float-chip.c9 {
      bottom: 10%;
      right: -10%;
      animation-delay: 3s;
    }

    .float-chip.c10 {
      bottom: 30%;
      right: -18%;
      animation-delay: 3s;
    }


    @keyframes floaty {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-12px);
      }
    }

    .scroll-cue {
      position: absolute;
      bottom: 18px;
      left: 50%;
      transform: translateX(-50%);
      color: rgba(255, 255, 255, 0.5);
      animation: floaty 2.4s ease-in-out infinite;
    }

    .scroll-cue svg {
      width: 22px;
      height: 22px;
    }

    /* ================= OVERVIEW (What is D365) ================= */
    .overview {
      padding: 96px 0;
      background: #fff;
    }

    .overview .wrap {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 64px;
      align-items: start;
    }

    .overview h2 {
      font-size: 36px;
      font-weight: 800;
      letter-spacing: -.015em;
      line-height: 1.2;
      color: var(--ink);
    }

    .overview p.body-text {
      margin-top: 18px;
      font-size: 16.5px;
      line-height: 1.75;
      color: var(--slate-600);
    }

    .overview p.body-text+p.body-text {
      margin-top: 14px;
    }

    .stat-line {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-top: 26px;
      padding: 14px 18px;
      background: var(--blue-50);
      border-radius: 14px;
    }

    .stat-line svg {
      width: 20px;
      height: 20px;
      color: var(--blue-600);
      flex-shrink: 0;
    }

    .stat-line span {
      font-size: 14px;
      font-weight: 600;
      color: var(--slate-700);
    }

    .module-grid {
      margin-top: 60px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .module-chip {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 20px;
      background: var(--bg-alt);
      border: 1px solid var(--border);
      border-radius: 14px;
      transition: transform .25s var(--ease), box-shadow .25s var(--ease), border-color .25s var(--ease), background .25s var(--ease);
    }

    .module-chip:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card);
      border-color: var(--blue-100);
      background: #fff;
    }
/* 
    .module-chip .ic {
      width: 48px;
      height: 48px;
      border-radius: 10px;
      background: #fff;
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: var(--blue-600);
    } */

    .module-chip .ic svg {
      width: 19px;
      height: 19px;
    }

    .module-chip strong {
      font-size: 18px;
      font-weight: 700;
      color: var(--ink);
      display: block;
    }

    .module-chip small {
      font-size: 16px;
      color: var(--slate-500);
    }

    /* ================= CHALLENGES ================= */
    .challenges {
      padding: 96px 0;
      background: var(--bg-alt);
    }

    .challenge-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .challenge-card {
      background: #fff;
      border-radius: 16px;
      padding: 26px 24px;
      border: 1px solid var(--border);
      border-left: 4px solid var(--red-500);
      transition: transform .3s var(--ease), box-shadow .3s var(--ease);
    }

    .challenge-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-card-hover);
    }

    .challenge-card .ic {
      width: 42px;
      height: 42px;
      border-radius: 11px;
      background: var(--red-100);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--red-600);
      margin-bottom: 16px;
    }

    .challenge-card .ic svg {
      width: 21px;
      height: 21px;
    }

    .challenge-card h3 {
      font-size: 16.5px;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 8px;
      line-height: 1.35;
    }

    .challenge-card p {
      font-size: 14px;
      line-height: 1.6;
      color: var(--slate-600);
    }

    /* ================= WHY D365 ================= */
    .why {
      padding: 96px 0;
      background: #fff;
    }

    .why .wrap {
      display: grid;
      grid-template-columns: 1fr .92fr;
      gap: 60px;
      align-items: center;
    }

    .why-list {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .why-item {
      display: flex;
      gap: 16px;
    }

    .why-item .ic {
      width: 46px;
      height: 46px;
      border-radius: 12px;
      background: var(--blue-50);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--blue-600);
      flex-shrink: 0;
    }

    .why-item .ic svg {
      width: 22px;
      height: 22px;
    }

    .why-item h3 {
      font-size: 16.5px;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 5px;
    }

    .why-item p {
      font-size: 14.5px;
      line-height: 1.6;
      color: var(--slate-600);
    }

    .why-panel {
      background: linear-gradient(150deg, var(--navy-900), var(--navy-700));
      border-radius: 24px;
      padding: 38px 34px;
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .why-panel .dots-bg {
      background-size: 18px 18px;
      opacity: .5;
    }

    .why-panel h4 {
      font-size: 13px;
      letter-spacing: .05em;
      color: var(--blue-400);
      font-weight: 700;
      text-transform: uppercase;
      margin-bottom: 18px;
      position: relative;
      z-index: 1;
    }

    .eco-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      position: relative;
      z-index: 1;
    }

    .eco-item {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 12px;
      padding: 13px 14px;
      font-size: 13.5px;
      font-weight: 600;
      transition: background .25s, transform .25s;
    }

    .eco-item:hover {
      background: rgba(255, 255, 255, 0.12);
      transform: translateY(-3px);
    }

    .eco-item svg {
      width: 18px;
      height: 18px;
      color: var(--blue-400);
      flex-shrink: 0;
    }

    .why-panel .quote {
      margin-top: 26px;
      padding-top: 22px;
      border-top: 1px solid rgba(255, 255, 255, 0.14);
      font-size: 14.5px;
      line-height: 1.6;
      color: rgba(229, 236, 247, 0.82);
      position: relative;
      z-index: 1;
    }

    .why-panel .quote strong {
      color: #fff;
    }

    /* ================= ROI STATS ================= */
    .roi {
      padding: 88px 0;
      background: var(--navy-900);
      color: #fff;
      overflow: hidden;
    }

    .roi .dots-bg {
      background-size: 24px 24px;
    }

    .roi .wrap {
      position: relative;
      z-index: 1;
    }

    .roi .section-head h2,
    .roi .section-head p {
      color: #fff;
    }

    .roi .section-head p {
      color: rgba(229, 236, 247, 0.75);
    }

    .stat-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
      text-align: center;
    }

    .stat-box .num {
      font-size: 46px;
      font-weight: 800;
      letter-spacing: -.02em;
      background: linear-gradient(95deg, #fff, #bcd4ff);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .stat-box .label {
      margin-top: 8px;
      font-size: 14px;
      font-weight: 600;
      color: var(--blue-400);
    }

    .roi-note {
      text-align: center;
      margin-top: 38px;
      font-size: 13px;
      color: rgba(229, 236, 247, 0.5);
    }

    /* ================= APPROACH ================= */
    .approach {
      padding: 96px 0;
      background: #fff;
    }

    .timeline {
      position: relative;
      max-width: 920px;
      margin: 0 auto;
    }

    .timeline::before {
      content: "";
      position: absolute;
      top: 0;
      bottom: 0;
      left: 35px;
      width: 2px;
      background: linear-gradient(to bottom, var(--blue-100), var(--blue-500), var(--blue-100));
    }

    .tl-step {
      position: relative;
      padding-left: 90px;
      margin-bottom: 42px;
    }

    .tl-step:last-child {
      margin-bottom: 0;
    }

    .tl-num {
      position: absolute;
      left: 0;
      top: 0;
      width: 71px;
      height: 71px;
      border-radius: 50%;
      background: #fff;
      border: 2px solid var(--blue-500);
      color: var(--blue-600);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      font-weight: 800;
      box-shadow: 0 8px 20px -8px rgba(47, 128, 255, 0.4);
    }

    .tl-content {
      background: var(--bg-alt);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 22px 26px;
      transition: transform .3s var(--ease), box-shadow .3s var(--ease);
    }

    .tl-step:hover .tl-content {
      transform: translateX(6px);
      box-shadow: var(--shadow-card);
    }

    .tl-content h3 {
      font-size: 18px;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 6px;
    }

    .tl-content p {
      font-size: 14.5px;
      line-height: 1.6;
      color: var(--slate-600);
    }

    .tl-tag {
      display: inline-block;
      margin-top: 10px;
      font-size: 12px;
      font-weight: 700;
      color: var(--blue-600);
      background: var(--blue-50);
      padding: 4px 10px;
      border-radius: 999px;
    }

    /* ================= AI / COPILOT ================= */
    .ai-section {
      padding: 96px 0;
      background: linear-gradient(180deg, #0a1424 0%, #0c1c33 100%);
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .ai-section .glow {
      position: absolute;
      width: 560px;
      height: 560px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(124, 108, 242, 0.28), transparent 70%);
      top: -220px;
      right: -160px;
      filter: blur(10px);
    }

    .ai-section .glow2 {
      position: absolute;
      width: 480px;
      height: 480px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(47, 128, 255, 0.22), transparent 70%);
      bottom: -220px;
      left: -160px;
      filter: blur(10px);
    }

    .ai-section .wrap {
      position: relative;
      z-index: 1;
    }

    .ai-section .section-head h2,
    .ai-section .section-head p {
      color: #fff;
    }

    .ai-section .section-head p {
      color: rgba(229, 236, 247, 0.75);
    }

    .ai-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .ai-card {
      position: relative;
      padding: 26px 22px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.045);
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: transform .3s var(--ease), border-color .3s var(--ease), background .3s var(--ease);
    }

    .ai-card::before {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: 18px;
      padding: 1px;
      background: linear-gradient(135deg, rgba(124, 108, 242, 0.6), rgba(47, 128, 255, 0));
      -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
      opacity: 0;
      transition: opacity .3s;
    }

    .ai-card:hover {
      transform: translateY(-6px);
      background: rgba(255, 255, 255, 0.075);
      border-color: rgba(124, 108, 242, 0.45);
    }

    .ai-card:hover::before {
      opacity: 1;
    }

    .ai-card .ic {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      margin-bottom: 16px;
      background: linear-gradient(135deg, #5b9dff, #7c6cf2);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }

    .ai-card .ic svg {
      width: 21px;
      height: 21px;
    }

    .ai-card h3 {
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .ai-card p {
      font-size: 14px;
      line-height: 1.6;
      color: rgba(229, 236, 247, 0.72);
    }

    .ai-cta {
      text-align: center;
      margin-top: 44px;
    }

    /* ================= BOTTOM CTA ================= */
    .cta-section {
      padding: 96px 0 100px;
      background: var(--bg-alt);
    }

    .cta-box {
      background: #fff;
      border-radius: 28px;
      box-shadow: 0 24px 60px -24px rgba(15, 35, 75, 0.18);
      overflow: hidden;
      display: grid;
      grid-template-columns: 1fr 1fr;
    }

    .cta-left {
      padding: 54px 50px;
    }

    .cta-left h2 {
      font-size: 32px;
      font-weight: 800;
      line-height: 1.22;
      letter-spacing: -.015em;
      color: var(--ink);
    }

    .cta-left p.lead {
      margin-top: 14px;
      font-size: 15.5px;
      line-height: 1.6;
      color: var(--slate-600);
    }

    .cta-points {
      margin-top: 28px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .cta-points li {
      display: flex;
      gap: 12px;
    }

    .cta-points .ic {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #e9fbf0;
      color: var(--green-500);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .cta-points .ic svg {
      width: 13px;
      height: 13px;
    }

    .cta-points strong {
      font-size: 14.5px;
      font-weight: 700;
      color: var(--ink);
      display: block;
    }

    .cta-points span {
      font-size: 13px;
      color: var(--slate-500);
    }

    .call-box {
      margin-top: 30px;
      background: var(--bg-alt);
      border-radius: 14px;
      padding: 16px 18px;
      display: flex;
      gap: 14px;
      align-items: center;
    }

    .call-box .ic {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--blue-500);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .call-box .ic svg {
      width: 18px;
      height: 18px;
    }

    .call-box strong {
      font-size: 14px;
      color: var(--ink);
      display: block;
    }

    .call-box a {
      font-size: 14px;
      color: var(--blue-600);
      font-weight: 700;
    }

    .call-box small {
      font-size: 12px;
      color: var(--slate-500);
    }

    .cta-right {
      background: var(--bg-alt);
      padding: 46px 50px;
      border-left: 1px solid var(--border);
    }

    .cta-right h3 {
      font-size: 19px;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 22px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 18px;
    }

    .form-row.single {
      grid-template-columns: 1fr;
    }

    .field label {
      font-size: 12.5px;
      font-weight: 700;
      color: var(--slate-700);
      display: block;
      margin-bottom: 6px;
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      border: none;
      border-bottom: 1.5px solid var(--border);
      background: transparent;
      padding: 9px 2px;
      font-size: 14.5px;
      font-family: inherit;
      color: var(--ink);
      transition: border-color .25s;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
      outline: none;
      border-color: var(--blue-500);
    }

    .field textarea {
      resize: vertical;
      min-height: 60px;
    }

    .form-submit {
      width: 100%;
      justify-content: center;
      margin-top: 6px;
    }

    .form-secure {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      margin-top: 14px;
      font-size: 12px;
      color: var(--slate-500);
    }

    .form-secure svg {
      width: 13px;
      height: 13px;
    }

    .form-success {
      display: none;
      text-align: center;
      padding: 30px 10px;
    }

    .form-success.show {
      display: block;
    }

    .form-success .ic {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: #e9fbf0;
      color: var(--green-500);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
    }

    .form-success .ic svg {
      width: 28px;
      height: 28px;
    }

    .form-success h4 {
      font-size: 18px;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 6px;
    }

    .form-success p {
      font-size: 14px;
      color: var(--slate-600);
    }

    /* ================= FOOTER ================= */
    footer {
      background: var(--navy-950);
      color: rgba(229, 236, 247, 0.7);
      padding: 64px 0 0;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
      gap: 40px;
      padding-bottom: 48px;
    }

    .footer-grid .logo .name {
      color: #fff;
    }

    .footer-about {
      margin-top: 16px;
      font-size: 14px;
      line-height: 1.6;
      max-width: 280px;
    }

    .social-row {
      display: flex;
      gap: 12px;
      margin-top: 20px;
    }

    .social-row a {
      width: 34px;
      height: 34px;
      border-radius: 9px;
      background: rgba(255, 255, 255, 0.06);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background .2s;
    }

    .social-row a:hover {
      background: rgba(255, 255, 255, 0.14);
    }

    .social-row svg {
      width: 16px;
      height: 16px;
      color: #fff;
    }

    .footer-grid h5 {
      font-size: 12px;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: rgba(229, 236, 247, 0.45);
      font-weight: 700;
      margin-bottom: 18px;
    }

    .footer-grid ul {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .footer-grid a {
      font-size: 14px;
      transition: color .2s;
    }

    .footer-grid a:hover {
      color: #fff;
    }

    .contact-item {
      display: flex;
      gap: 10px;
      align-items: flex-start;
      font-size: 14px;
      margin-bottom: 14px;
    }

    .contact-item svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
      margin-top: 2px;
      color: var(--blue-400);
    }

    .newsletter {
      margin-top: 18px;
    }

    .newsletter p {
      font-size: 13px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 10px;
    }

    .newsletter form {
      display: flex;
      background: rgba(255, 255, 255, 0.06);
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .newsletter input {
      flex: 1;
      background: none;
      border: none;
      padding: 10px 12px;
      font-size: 13px;
      color: #fff;
    }

    .newsletter input::placeholder {
      color: rgba(229, 236, 247, 0.4);
    }

    .newsletter button {
      background: var(--blue-500);
      border: none;
      color: #fff;
      padding: 0 14px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .newsletter button svg {
      width: 16px;
      height: 16px;
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      padding: 22px 0;
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      color: rgba(229, 236, 247, 0.45);
    }

    .footer-bottom .links {
      display: flex;
      gap: 24px;
    }

    .footer-bottom a:hover {
      color: #fff;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width:980px) {
      .hero .wrap {
        grid-template-columns: 1fr;
      }

      .hero-graphic {
        height: 340px;
        margin-top: 10px;
      }

      .overview .wrap {
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .why .wrap {
        grid-template-columns: 1fr;
      }

      .why-panel {
        order: -1;
      }

      .challenge-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .ai-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .stat-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 32px;
      }

      .cta-box {
        grid-template-columns: 1fr;
      }

      .cta-right {
        border-left: none;
        border-top: 1px solid var(--border);
      }

      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width:760px) {

      nav.main-nav,
      .header-cta .btn-outline-dark {
        display: none;
      }

      .header-cta .btn-primary {
        display: none;
      }

      .menu-toggle {
        display: block;
      }

      .hero {
        padding: 130px 0 70px;
      }

      .hero-copy h1 {
        font-size: 36px;
      }

      .hero-copy p.lead {
        font-size: 16px;
      }

      .hero-actions .btn {
        flex: 1;
      }

      .hero-graphic {
        display: none;
      }

      .section-head h2 {
        font-size: 28px;
      }

      .overview,
      .challenges,
      .why,
      .approach,
      .ai-section,
      .roi,
      .cta-section {
        padding: 64px 0;
      }

      .challenge-grid {
        grid-template-columns: 1fr;
      }

      .module-grid {
        grid-template-columns: 1fr;
      }

      .ai-grid {
        grid-template-columns: 1fr;
      }

      .stat-grid {
        grid-template-columns: 1fr 1fr;
      }

      .stat-box .num {
        font-size: 34px;
      }

      .cta-left,
      .cta-right {
        padding: 34px 26px;
      }

      .form-row {
        grid-template-columns: 1fr;
      }

      .footer-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }

      .footer-bottom {
        flex-direction: column;
        gap: 10px;
        text-align: center;
      }
    }

    /* mobile menu panel */
    .mobile-panel {
      position: fixed;
      inset: 0;
      background: var(--navy-950);
      z-index: 300;
      display: flex;
      flex-direction: column;
      padding: 26px 24px;
      transform: translateX(100%);
      transition: transform .35s var(--ease);
    }

    .mobile-panel.open {
      transform: translateX(0);
    }

    .mobile-panel .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }

    .mobile-panel .top button {
      background: none;
      border: none;
      color: #fff;
    }

    .mobile-panel .top svg {
      width: 26px;
      height: 26px;
    }

    .mobile-panel a {
      display: block;
      font-size: 20px;
      font-weight: 700;
      color: #fff;
      padding: 16px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .mobile-panel .btn {
      margin-top: 28px;
    }
  </style>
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
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>

<body>

  <?php include '../includes/navbar.php'; ?>



  <!-- ================= 1. HERO ================= -->
  <section class="hero">
    <div class="wrap">
      <div class="hero-copy reveal in">
        <div class="eyebrow onDark">Dynamics 365 Solutions</div>
        <h1>Solutions Built to Run Your<br>Entire Business — <span class="grad">Connected & Intelligent</span></h1>
        <p class="lead">Finance, supply chain, sales and service on one Microsoft platform — implemented by a team with
          20+ years of ERP expertise and 200+ successful go-lives.</p>
        <div class="hero-actions">
          <a href="#cta" class="btn btn-primary">Book a Free Consultation
            <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2.4">
              <path d="M5 12h14M13 5l7 7-7 7" />
            </svg>
          </a>
          <a href="#approach" class="btn btn-outline-dark">See How We Implement</a>
        </div>
        <div class="trust-row">
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
              <path d="M20 6L9 17l-5-5" />
            </svg> 6 Dynamics 365 Modules</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
              <path d="M20 6L9 17l-5-5" />
            </svg> End-to-End Delivery</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
              <path d="M20 6L9 17l-5-5" />
            </svg> Microsoft Certified</span>
        </div>
      </div>

      <div class="hero-graphic reveal-scale in">
        <div class="orbit-ring r1"></div>
        <div class="orbit-ring r2"></div>
        <div class="core">
          <img src="\assets\images\Dynamics 365 Product Family Icons\Dynamics365_scalable.svg" alt="">
        </div>

        <div class="float-chip c1">
          <img src="\assets\images\Dynamics 365 App Icons\Finance_scalable.svg" alt="Finance">
          Finance
        </div>
        <div class="float-chip c2">
          <img src="\assets\images\Dynamics 365 App Icons\SupplyChainManagement_scalable.svg"
            alt="Supply Chain">
          Supply Chain
        </div>
        <div class="float-chip c3">
          <img src="\assets\images\Dynamics 365 App Icons\Sales_scalable.svg" alt="Sales">
          Sales
        </div>
        <div class="float-chip c4">
          <img src="\assets\images\Dynamics 365 App Icons\CustomerServices_scalable.svg"
            alt="Service">
          Service
        </div>
        <div class="float-chip c5">
          <img src="\assets\images\Dynamics 365 App Icons\BusinessCentral_scalable.svg"
            alt="Business Central">
          Business Central
        </div>
        <div class="float-chip c6">
          <img src="\assets\images\icons\icons8-ai-48.png" alt="Copilot AI">
          Copilot AI
        </div>
        <div class="float-chip c7">
          <img src="\assets\images\Dynamics 365 App Icons\HumanResources_scalable.svg"
            alt="Human Resources">
          Human Resources
        </div>
        <div class="float-chip c8">
          <img src="\assets\images\Dynamics 365 App Icons\Commerce_scalable.svg"
            alt="Commerce">
          Commerce
        </div>
        <div class="float-chip c9">
          <img src="\assets\images\Dynamics 365 App Icons\CustomerInsights_scalable.svg"
            alt="Customer Insights">
          Customer Insights
        </div>
        <div class="float-chip c10">
          <img src="\assets\images\Dynamics 365 App Icons\ProjectOperations_scalable.svg"
            alt="Copilot AI">
          Project operations
        </div>
      </div>

    </div>
  </section>

  <!-- ================= 2. WHAT IS DYNAMICS 365 ================= -->
  <section class="overview" id="overview">
    <div class="wrap">
      <div class="reveal">
        <div class="eyebrow blue">Platform Overview</div>
        <h2>What Is Microsoft Dynamics&nbsp;365?</h2>
        <p class="body-text">Dynamics 365 is Microsoft's cloud-based suite of ERP and CRM applications that brings
          finance, operations, sales and customer service onto one connected platform — replacing the disconnected
          spreadsheets and legacy systems most growing businesses outgrow.</p>
        <p class="body-text">Every module shares the same data model and is built on Microsoft Azure, so information
          entered once in supply chain shows up instantly in finance, sales and reporting — with Copilot AI built in
          throughout to automate routine work.</p>
        <div class="stat-line">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z" />
          </svg>
          <span>Recognized as a Leader by Gartner in Cloud ERP &amp; CRM Suites</span>
        </div>
      </div>
      <div class="module-grid reveal">
        <div class="module-chip">
          <div class="ic"><img src="\assets\images\Dynamics 365 App Icons\BusinessCentral_scalable.svg"
              alt="Business Central"></div>
          <div><strong>Business Central</strong><small>All-in-one ERP for growing businesses</small></div>
        </div>
        <div class="module-chip">
          <div class="ic"><img src="\assets\images\Dynamics 365 App Icons\Finance_scalable.svg" alt="Finance"></div>
          <div><strong>Finance</strong><small>Enterprise-scale financial management</small></div>
        </div>
        <div class="module-chip">
          <div class="ic"><img src="\assets\images\Dynamics 365 App Icons\SupplyChainManagement_scalable.svg"
              alt="Supply Chain"></div>
          <div><strong>Supply Chain</strong><small>Demand, inventory &amp; logistics</small></div>
        </div>
        <div class="module-chip">
          <div class="ic"><img src="\assets\images\Dynamics 365 App Icons\Sales_scalable.svg" alt="Sales"></div>
          <div><strong>Sales</strong><small>Pipeline &amp; revenue intelligence</small></div>
        </div>
        <div class="module-chip">
          <div class="ic"><img src="\assets\images\Dynamics 365 App Icons\CustomerServices_scalable.svg"
              alt="Customer Service"></div>
          <div><strong>Customer Service</strong><small>Case management &amp; support</small></div>
        </div>
        <div class="module-chip">
          <div class="ic"><img src="\assets\images\icons\icons8-ai-48.png" alt="Copilot AI"></div>
          <div><strong>Copilot AI</strong><small>Built-in AI across every module</small></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 4. BUSINESS CHALLENGES WE SOLVE ================= -->
  <section class="challenges" id="challenges">
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow red">Business Challenges We Solve</div>
        <h2>Running Your Business Shouldn't Feel Like This</h2>
        <p>If any of these sound familiar, your systems are working against you — not for you.</p>
      </div>
      <div class="challenge-grid">
        <div class="challenge-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="7" cy="7" r="3" />
              <circle cx="17" cy="7" r="3" />
              <circle cx="12" cy="17" r="3" />
            </svg></div>
          <h3>Disconnected systems &amp; data silos</h3>
          <p>Finance, sales and operations run on separate tools that don't talk to each other, so no one sees the full
            picture.</p>
        </div>
        <div class="challenge-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="16" rx="2" />
              <path d="M7 9h10M7 13h10M7 17h6" />
            </svg></div>
          <h3>Manual processes &amp; spreadsheet chaos</h3>
          <p>Critical decisions rely on spreadsheets that are outdated the moment they're exported.</p>
        </div>
        <div class="challenge-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2C7 7 5 10 5 14a7 7 0 0014 0c0-4-2-7-7-12z" />
            </svg></div>
          <h3>Limited visibility into operations</h3>
          <p>Leaders find out about problems weeks after they've already cost the business money.</p>
        </div>
        <div class="challenge-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2l9 4v6c0 5-3.5 8.5-9 10-5.5-1.5-9-5-9-10V6z" />
              <path d="M9.5 12l1.8 1.8L15 10" />
            </svg></div>
          <h3>Inaccurate financial reporting</h3>
          <p>Month-end close takes days of reconciliation, and the numbers still don't fully match.</p>
        </div>
        <div class="challenge-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="7" width="18" height="13" rx="1" />
              <path d="M3 11h18M9 7V4h6v3" />
            </svg></div>
          <h3>Inventory &amp; supply chain blind spots</h3>
          <p>Stock-outs and overstocking happen because demand forecasting is a guessing game.</p>
        </div>
        <div class="challenge-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 17l5-9 4 5 3-4 6 8" />
            </svg></div>
          <h3>Inability to scale with growth</h3>
          <p>Your current system worked at 20 people — it's holding you back at 200.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 5. WHY MICROSOFT DYNAMICS 365 ================= -->
  <section class="why-modern">

    <div class="wrap">

      <div class="section-head text-center reveal-up">
        <div class="eyebrow blue">Why Dynamics 365</div>
        <h2>Why Businesses Choose Dynamics 365</h2>
        <p>
          A unified cloud platform that connects finance,
          operations, sales, service and AI.
        </p>
      </div>

      <div class="why-grid">

        <!-- Left Side -->
        <div class="why-main-card reveal-up">

          <div class="platform-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="18" height="18" rx="3" />
              <path d="M8 8h8v8H8z" />
            </svg>
          </div>

          <h3>Connected Business Platform</h3>

          <p>
            Dynamics 365 unifies Finance, Supply Chain,
            Sales, Service and Analytics into one intelligent
            cloud ecosystem powered by Microsoft AI.
          </p>

        </div>

        <!-- Right Side -->
        <div class="feature-grid">

          <div class="feature-card reveal-up delay-1">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 7v5l3 3"></path>
              </svg>
            </div>
            <h4>Real-Time Data</h4>
            <p>
              Single source of truth across every department.
            </p>
          </div>

          <div class="feature-card reveal-up delay-2">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5z"></path>
              </svg>
            </div>
            <h4>AI + Copilot</h4>
            <p>
              Built-in intelligence for faster decisions.
            </p>
          </div>

          <div class="feature-card reveal-up delay-3">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="4" y="4" width="6" height="6" rx="1"></rect>
                <rect x="14" y="4" width="6" height="6" rx="1"></rect>
                <rect x="4" y="14" width="6" height="6" rx="1"></rect>
                <rect x="14" y="14" width="6" height="6" rx="1"></rect>
              </svg>
            </div>
            <h4>Microsoft 365</h4>
            <p>
              Works seamlessly with Teams, Outlook and Excel.
            </p>
          </div>

          <div class="feature-card reveal-up delay-4">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z"></path>
                <path d="M9 12l2 2 4-4"></path>
              </svg>
            </div>
            <h4>Enterprise Security</h4>
            <p>
              Azure-powered security, compliance and governance.
            </p>
          </div>

        </div>

      </div>

    </div>

  </section>

  <!-- ================= 7. ROI / BUSINESS VALUE STATS ================= -->
  <!-- <section class="roi" id="roi">
    <div class="dots-bg"></div>
    <div class="wrap">
      <div class="section-head reveal in">
        <div class="eyebrow onDark">Business Value</div>
        <h2>Real Outcomes From Real Implementations</h2>
        <p>Average results reported by Nevas clients within 12 months of going live on Dynamics&nbsp;365.</p>
      </div>
      <div class="stat-grid">
        <div class="stat-box reveal in">
          <div class="num" data-count="30" data-suffix="%">30%</div>
          <div class="label">Lower Operating Costs</div>
        </div>
        <div class="stat-box reveal in">
          <div class="num" data-count="25" data-suffix="%">25%</div>
          <div class="label">Faster Financial Close</div>
        </div>
        <div class="stat-box reveal in">
          <div class="num" data-count="40" data-suffix="%">40%</div>
          <div class="label">Better Inventory Accuracy</div>
        </div>
        <div class="stat-box reveal in">
          <div class="num" data-count="9" data-suffix=" mo">9 mo</div>
          <div class="label">Average Time to ROI</div>
        </div>
      </div>
      <p class="roi-note">Figures are directional averages across Nevas-led engagements and will vary by industry, scope
        and starting maturity.</p>
    </div>
  </section> -->

  <!-- ================= 8. OUR IMPLEMENTATION APPROACH ================= -->
  <section class="approach" id="approach">
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow blue">How We Work</div>
        <h2>Our Implementation Approach</h2>
        <p>A proven six-step methodology that takes you from first workshop to ongoing optimization.</p>
      </div>
      <div class="timeline">
        <div class="tl-step reveal">
          <div class="tl-num">01</div>
          <div class="tl-content">
            <h3>Discover &amp; Assess</h3>
            <p>We run discovery workshops and a readiness assessment to understand your processes, pain points and
              goals.</p>
            <span class="tl-tag">1–2 weeks</span>
          </div>
        </div>
        <div class="tl-step reveal">
          <div class="tl-num">02</div>
          <div class="tl-content">
            <h3>Design &amp; Roadmap</h3>
            <p>We map your requirements to the right Dynamics 365 modules and build a phased rollout roadmap and budget.
            </p>
            <span class="tl-tag">2–3 weeks</span>
          </div>
        </div>
        <div class="tl-step reveal">
          <div class="tl-num">03</div>
          <div class="tl-content">
            <h3>Configure &amp; Build</h3>
            <p>Our certified consultants configure the platform, build integrations, and tailor workflows to your
              business.</p>
            <span class="tl-tag">4–8 weeks</span>
          </div>
        </div>
        <div class="tl-step reveal">
          <div class="tl-num">04</div>
          <div class="tl-content">
            <h3>Data Migration &amp; Testing</h3>
            <p>Clean, validated data migration followed by structured user acceptance testing before anything goes live.
            </p>
            <span class="tl-tag">3–4 weeks</span>
          </div>
        </div>
        <div class="tl-step reveal">
          <div class="tl-num">05</div>
          <div class="tl-content">
            <h3>Training &amp; Go-Live</h3>
            <p>Role-based training gets your team confident, followed by a managed cutover and hypercare support window.
            </p>
            <span class="tl-tag">2 weeks</span>
          </div>
        </div>
        <div class="tl-step reveal">
          <div class="tl-num">06</div>
          <div class="tl-content">
            <h3>Support &amp; Optimize</h3>
            <p>Ongoing managed services keep the platform tuned, updated and aligned to your business as it evolves.</p>
            <span class="tl-tag">Continuous</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 9. AI & COPILOT CAPABILITIES ================= -->
  <section class="ai-section" id="ai">
    <div class="glow"></div>
    <div class="glow2"></div>
    <div class="wrap">
      <div class="section-head reveal">
        <div class="eyebrow onDark">AI-Powered ERP</div>
        <h2>Work Smarter With Microsoft Copilot</h2>
        <p>Generative AI is built into every Dynamics 365 module — turning routine admin into a few seconds of
          conversation.</p>
      </div>
      <div class="ai-grid">
        <div class="ai-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 3v18h18M7 14l4-4 3 3 5-6" />
            </svg></div>
          <h3>Copilot in Finance</h3>
          <p>Automates reconciliations, flags anomalies, and drafts financial summaries in plain language.</p>
        </div>
        <div class="ai-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 17l5-5 4 4 8-8" />
              <path d="M14 8h6v6" />
            </svg></div>
          <h3>Copilot in Sales</h3>
          <p>Drafts outreach emails, summarizes deals, and recommends the next-best action on every opportunity.</p>
        </div>
        <div class="ai-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="2" y="9" width="13" height="8" rx="1" />
              <path d="M15 12h3l3 3v2h-6z" />
              <circle cx="6" cy="19" r="1.6" />
              <circle cx="17" cy="19" r="1.6" />
            </svg></div>
          <h3>Copilot in Supply Chain</h3>
          <p>Predicts shortages before they happen and recommends optimal stock levels from demand signals.</p>
        </div>
        <div class="ai-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path
                d="M4 13a8 8 0 0116 0M4 13v4a2 2 0 002 2h1v-7H6a2 2 0 00-2 2zM20 13v4a2 2 0 01-2 2h-1v-7h1a2 2 0 012 2z" />
            </svg></div>
          <h3>Copilot in Customer Service</h3>
          <p>Suggests case resolutions and summarizes long conversation threads instantly for agents.</p>
        </div>
        <div class="ai-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="4" y="3" width="16" height="18" rx="1" />
              <path d="M9 8h2M13 8h2M9 12h2M13 12h2" />
            </svg></div>
          <h3>Copilot in Business Central</h3>
          <p>Answers business questions in natural language and surfaces smart cash-flow insights.</p>
        </div>
        <div class="ai-card reveal">
          <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="3" />
              <path
                d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1" />
            </svg></div>
          <h3>Copilot Studio</h3>
          <p>Build custom AI agents trained on your own processes — no code required.</p>
        </div>
      </div>
      <div class="ai-cta reveal">
        <a href="#cta" class="btn btn-primary">See Copilot in a Live Demo
          <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2.4">
            <path d="M5 12h14M13 5l7 7-7 7" />
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ================= 11. LEAD CAPTURE / BOTTOM CTA ================= -->
  <section class="cta-section" id="cta">
    <div class="wrap">
      <div class="cta-box reveal">
        <div class="cta-left">
          <div class="eyebrow blue">Get Started</div>
          <h2>Ready to Find the Right Dynamics 365 Solution for You?</h2>
          <p class="lead">Talk to our experts and get a <strong>free ERP readiness assessment</strong> — no commitment,
            no jargon.</p>
          <ul class="cta-points">
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                  <path d="M20 6L9 17l-5-5" />
                </svg></span>
              <div><strong>Response within 24 hours</strong><span>We take every inquiry seriously</span></div>
            </li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                  <path d="M20 6L9 17l-5-5" />
                </svg></span>
              <div><strong>Free, no-obligation consultation</strong><span>No pressure, just expert guidance</span></div>
            </li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                  <path d="M20 6L9 17l-5-5" />
                </svg></span>
              <div><strong>Microsoft Certified experts</strong><span>Gold Partner credentials you can trust</span></div>
            </li>
          </ul>
          <div class="call-box">
            <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path
                  d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.7a2 2 0 01-.5 2.1L8 9.7a16 16 0 006 6l1.2-1.2a2 2 0 012.1-.5c.9.3 1.8.5 2.7.6a2 2 0 011.7 2z" />
              </svg></div>
            <div><strong>Or call us directly</strong><a href="tel:+1000000000">+1 (xxx) xxx-xxxx</a><br><small>Available
                Mon–Fri, 9am–6pm EST</small></div>
          </div>
        </div>
        <div class="cta-right">
          <div id="ctaFormWrap">
            <h3>Book My Free Consultation</h3>
            <form id="leadForm">
              <div class="form-row">
                <div class="field"><label>Full Name *</label><input type="text" required placeholder="Jane Doe"></div>
                <div class="field"><label>Company Name *</label><input type="text" required placeholder="Acme Inc.">
                </div>
              </div>
              <div class="form-row">
                <div class="field"><label>Work Email *</label><input type="email" required placeholder="jane@acme.com">
                </div>
                <div class="field"><label>Phone Number</label><input type="tel" placeholder="+1 (xxx) xxx-xxxx"></div>
              </div>
              <div class="form-row single">
                <div class="field"><label>Area of Interest *</label>
                  <select required>
                    <option value="" selected disabled>Select an area...</option>
                    <option>Business Central</option>
                    <option>Dynamics 365 Finance</option>
                    <option>Supply Chain Management</option>
                    <option>Cloud ERP Migration</option>
                    <option>AI &amp; Copilot</option>
                    <option>Not sure yet</option>
                  </select>
                </div>
              </div>
              <div class="form-row single">
                <div class="field"><label>Message (optional)</label><textarea
                    placeholder="Tell us a bit about your current setup..."></textarea></div>
              </div>
              <button type="submit" class="btn btn-primary form-submit">Book My Free Consultation
                <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2.4">
                  <path d="M5 12h14M13 5l7 7-7 7" />
                </svg>
              </button>
              <div class="form-secure"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                  <rect x="4" y="10" width="16" height="10" rx="2" />
                  <path d="M8 10V7a4 4 0 018 0v3" />
                </svg>Your data is 100% secure and will never be shared.</div>
            </form>
          </div>
          <div class="form-success" id="formSuccess">
            <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                <path d="M20 6L9 17l-5-5" />
              </svg></div>
            <h4>Thanks — request received!</h4>
            <p>A Dynamics 365 specialist will reach out within 24 hours.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER ================= -->

  <?php include '../includes/footer.php'; ?>

  <script>
    // header scroll state
    const header = document.getElementById('siteHeader');

    if (header) {
      window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 40);
      });
    }

    // mobile menu
    const panel = document.getElementById('mobilePanel');
    const menuToggle = document.getElementById('menuToggle');
    const menuClose = document.getElementById('menuClose');

    if (panel && menuToggle && menuClose) {
      menuToggle.addEventListener('click', () => panel.classList.add('open'));
      menuClose.addEventListener('click', () => panel.classList.remove('open'));

      panel.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => panel.classList.remove('open'));
      });
    }
    // scroll reveal
    const revealEls = document.querySelectorAll('.reveal, .reveal-scale');
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
          setTimeout(() => entry.target.classList.add('in'), (i % 6) * 70);
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => io.observe(el));

    // animated counters
    const counters = document.querySelectorAll('.num[data-count]');
    const cio = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseFloat(el.getAttribute('data-count'));
        const suffix = el.getAttribute('data-suffix') || '';
        const dur = 1400;
        const start = performance.now();
        function tick(now) {
          const p = Math.min(1, (now - start) / dur);
          const eased = 1 - Math.pow(1 - p, 3);
          const val = Math.round(target * eased);
          el.textContent = val + suffix;
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
        cio.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach(el => cio.observe(el));

    // lead form fake-submit success state
    const leadForm = document.getElementById('leadForm');
    if (leadForm) {
      leadForm.addEventListener('submit', function (e) {
        e.preventDefault();
        // TODO: replace with real form submission / backend endpoint
        document.getElementById('ctaFormWrap').style.display = 'none';
        document.getElementById('formSuccess').classList.add('show');
      });
    }
    const revealElements = document.querySelectorAll('.reveal-up');

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
        }
      });
    }, {
      threshold: 0.15
    });

    revealElements.forEach(el => {
      observer.observe(el);
    });
  </script>
  <script src="../assets/js/script.js"></script>
</body>

</html>