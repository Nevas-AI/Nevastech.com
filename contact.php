<?php
/**
 * contact.php — Nevas Technologies
 * Contact Us Page
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us | Nevas Technologies</title>
  <meta name="description" content="Get in touch with Nevas Technologies for a free Dynamics 365 ERP consultation, support, or partnership inquiries." />

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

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

  <!-- Parent CSS -->
  <link rel="stylesheet" href="assets/css/style.css" />

  <style>
    /* Contact Page Specific Styles */
    .contact-hero {
      background: linear-gradient(135deg, #0a0e1a 0%, #0d1b35 50%, #0a1628 100%);
      min-height: 45vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      padding: 140px 0 80px;
    }
    .contact-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 80% 20%, rgba(24,145,255,0.15), transparent 50%),
                  radial-gradient(circle at 20% 80%, rgba(129,140,248,0.1), transparent 50%);
    }

    .contact-card {
      background: #fff;
      border: 1px solid #E2EDF8;
      border-radius: 20px;
      padding: 32px;
      transition: all 0.3s ease;
      height: 100%;
    }
    .contact-card:hover {
      box-shadow: 0 20px 40px rgba(24,145,255,0.08);
      transform: translateY(-4px);
      border-color: #BFD9F5;
    }
    
    .icon-box {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: rgba(24,145,255,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }

    /* Override form styles for light background if needed */
    .contact-form-wrapper {
      background: #fff;
      border-radius: 24px;
      padding: 40px;
      box-shadow: 0 24px 64px rgba(0,0,0,0.06);
      border: 1px solid #E2EDF8;
    }
    
    .contact-form-wrapper .form-input {
      background: #F8FBFF;
      border-color: #E2EDF8;
      color: #0D1B2A;
    }
    
    .contact-form-wrapper .form-input:focus {
      background: #fff;
      border-color: #1891FF;
      box-shadow: 0 0 0 4px rgba(24,145,255,0.1);
    }
    
    .contact-form-wrapper .form-label {
      color: #64748B;
    }
    
    .contact-form-wrapper .form-input:focus ~ .form-label,
    .contact-form-wrapper .form-input:not(:placeholder-shown) ~ .form-label {
      background: #fff;
      padding: 0 6px;
    }

    .global-map-bg {
      background-image: radial-gradient(#1891FF 1px, transparent 1px);
      background-size: 24px 24px;
      opacity: 0.1;
    }
  </style>
</head>

<body>

  <?php include 'includes/navbar.php'; ?>

  <!-- ══════════════════════════════════════════════
       HERO SECTION
  ══════════════════════════════════════════════ -->
  <section class="contact-hero">
    <div class="max-w-7xl mx-auto px-6 w-full relative z-10 text-center">
      <div class="trust-badge mb-6" style="display:inline-flex;background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2)">
        We're Here to Help
      </div>
      <h1 style="font-size:clamp(2.5rem,5vw,4rem);font-weight:900;color:#fff;line-height:1.1;margin-bottom:20px">
        Get in <span style="background:linear-gradient(135deg,#60C3FF,#1891FF);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Touch</span>
      </h1>
      <p style="font-size:1.1rem;color:rgba(255,255,255,0.7);line-height:1.75;max-width:600px;margin:0 auto">
        Whether you need a full ERP implementation, a system audit, or just have a quick question — our Dynamics 365 experts are ready to assist you.
      </p>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
       MAIN CONTENT: CONTACT INFO + FORM
  ══════════════════════════════════════════════ -->
  <section class="section-py" style="background:#F8FBFF;position:relative;z-index:2;margin-top:-40px;border-radius:40px 40px 0 0">
    <div class="max-w-7xl mx-auto px-6">
      
      <div class="grid lg:grid-cols-5 gap-12 lg:gap-16">
        
        <!-- Left: Contact Details (2 columns) -->
        <div class="lg:col-span-2">
          <h2 style="font-size:2rem;font-weight:800;color:#0D1B2A;margin-bottom:24px">How can we help?</h2>
          <p style="font-size:1rem;color:#4A5568;line-height:1.7;margin-bottom:40px">
            Fill out the form and a senior consultant will be in touch within 24 hours. Alternatively, reach out directly via phone or email.
          </p>

          <div class="flex flex-col gap-6 mb-10">
            <!-- Email -->
            <div style="display:flex;align-items:flex-start;gap:16px">
              <div class="icon-box" style="flex-shrink:0">
                <svg width="24" height="24" fill="none" stroke="#1891FF" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </div>
              <div>
                <div style="font-size:0.8rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px">General Inquiries</div>
                <a href="mailto:info@nevastech.com" style="font-size:1.1rem;font-weight:600;color:#0D1B2A;text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#1891FF'" onmouseout="this.style.color='#0D1B2A'">
                  info@nevastech.com
                </a>
              </div>
            </div>

            <!-- Phone -->
            <div style="display:flex;align-items:flex-start;gap:16px">
              <div class="icon-box" style="flex-shrink:0">
                <svg width="24" height="24" fill="none" stroke="#1891FF" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.58 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.54a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              </div>
              <div>
                <div style="font-size:0.8rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px">Sales & Support</div>
                <a href="tel:+919884042931" style="font-size:1.1rem;font-weight:600;color:#0D1B2A;text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#1891FF'" onmouseout="this.style.color='#0D1B2A'">
                  +91 98840 42931
                </a>
              </div>
            </div>
            
            <!-- Support -->
            <!-- <div style="display:flex;align-items:flex-start;gap:16px">
              <div class="icon-box" style="flex-shrink:0">
                <svg width="24" height="24" fill="none" stroke="#1891FF" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
              </div>
              <div>
                <div style="font-size:0.8rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px">Existing Clients Helpdesk</div>
                <a href="mailto:support@nevastech.com" style="font-size:1.1rem;font-weight:600;color:#0D1B2A;text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#1891FF'" onmouseout="this.style.color='#0D1B2A'">
                  support@nevastech.com
                </a>
              </div>
            </div> -->
          </div>
          
          <div style="padding:24px;background:#fff;border-radius:16px;border:1px solid #E2EDF8;display:inline-block">
            <div style="font-weight:700;color:#0D1B2A;margin-bottom:8px">Office Hours</div>
            <div style="color:#4A5568;font-size:0.9rem">Monday — Friday: 9:00 AM - 6:00 PM</div>
            <div style="color:#4A5568;font-size:0.9rem">Saturday & Sunday: Closed</div>
            <div style="font-size:0.75rem;color:#1891FF;margin-top:12px;font-weight:600">* 24/7 Support available at Chatbot</div>
          </div>
        </div>

        <!-- Right: The Form (3 columns) -->
        <div class="lg:col-span-3">
          <div class="contact-form-wrapper">
            <h3 style="font-size:1.5rem;font-weight:800;color:#0D1B2A;margin-bottom:24px">Book a Free Consultation</h3>
            
            <div id="form-success" class="form-success-msg mb-4" style="display:none">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:inline;margin-right:8px">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                <polyline points="22 4 12 14.01 9 11.01" />
              </svg>
              <span id="form-success-text"></span>
            </div>
            <div id="form-error" class="form-error-msg mb-4" style="display:none">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:inline;margin-right:8px">
                <circle cx="12" cy="12" r="10" />
                <line x1="15" y1="9" x2="9" y2="15" />
                <line x1="9" y1="9" x2="15" y2="15" />
              </svg>
              <span id="form-error-text"></span>
            </div>

            <form id="consultation-form" novalidate>
              <div class="grid grid-cols-2 gap-5">
                <div class="form-group" style="grid-column:span 2">
                  <input type="text" id="full_name" name="full_name" class="form-input" placeholder=" " required autocomplete="name" />
                  <label class="form-label" for="full_name">Full Name *</label>
                </div>
                <div class="form-group" style="grid-column:span 2">
                  <input type="text" id="company_name" name="company_name" class="form-input" placeholder=" " required autocomplete="organization" />
                  <label class="form-label" for="company_name">Company Name *</label>
                </div>
                <div class="form-group max-md:col-span-2">
                  <input type="email" id="work_email" name="work_email" class="form-input" placeholder=" " required autocomplete="email" />
                  <label class="form-label" for="work_email">Work Email *</label>
                </div>
                <div class="form-group max-md:col-span-2">
                  <input type="tel" id="phone_number" name="phone_number" class="form-input" placeholder=" " autocomplete="tel" />
                  <label class="form-label" for="phone_number">Phone Number</label>
                </div>
                <div class="form-group" style="grid-column:span 2">
                  <select id="area_of_interest" name="area_of_interest" class="form-input has-value" required>
                    <option value="">Select an area…</option>
                    <option value="Business Central">Dynamics 365 Business Central</option>
                    <option value="Finance">Dynamics 365 Finance</option>
                    <option value="Supply Chain">Dynamics 365 Supply Chain</option>
                    <option value="Implementation">New ERP Implementation</option>
                    <option value="Support">Support & Managed Services</option>
                    <option value="Other">Other</option>
                  </select>
                  <label class="form-label" for="area_of_interest" style="top:-8px;font-size:0.75rem;color:#1891FF;font-weight:600">Area of Interest *</label>
                </div>
                <div class="form-group" style="grid-column:span 2">
                  <textarea id="message" name="message" class="form-input" placeholder=" " rows="4" style="resize:vertical"></textarea>
                  <label class="form-label" for="message">How can we help you? (optional)</label>
                </div>
              </div>
              <button type="submit" class="btn-primary w-full justify-center mt-4" id="submit-btn" style="padding:16px">
                <span id="btn-text">Submit Request</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </button>
            </form>
            <p style="font-size:0.75rem;color:#64748B;text-align:center;margin-top:16px">
              🔒 Your data is 100% secure and will not be shared with third parties.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════════════
       GLOBAL LOCATIONS SECTION
  ══════════════════════════════════════════════ -->
  <section class="section-py" style="background:#fff;position:relative;overflow:hidden">
    <div class="global-map-bg" style="position:absolute;inset:0"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
      
      <div class="text-center mb-14">
        <h2 style="font-size:clamp(2rem,4vw,2.5rem);font-weight:800;color:#0D1B2A;margin-bottom:12px">Our Global Offices</h2>
        <p style="font-size:1.05rem;color:#4A5568;max-width:600px;margin:0 auto">We support clients across North America, Europe, and Asia-Pacific.</p>
      </div>

      <div class="grid md:grid-cols-2 gap-6">
        <!-- Location 1 -->
        <div class="contact-card">
          <div style="font-size:2rem;margin-bottom:12px">IN</div>
          <h3 style="font-size:1.25rem;font-weight:800;color:#0D1B2A;margin-bottom:8px">India</h3>
          <p style="font-size:0.95rem;color:#4A5568;line-height:1.6;margin-bottom:16px">
            39, Elumalai Street Tambaram West <br>
            Chennai- 600 045, India
          </p>
          <a href="tel:+919884042931" style="font-size:0.9rem;font-weight:600;color:#1891FF;text-decoration:none">+91 98840 42931</a>
        </div>

        <!-- Location 2 -->
        <div class="contact-card">
          <div style="font-size:2rem;margin-bottom:12px">USA</div>
          <h3 style="font-size:1.25rem;font-weight:800;color:#0D1B2A;margin-bottom:8px">United States</h3>
          <p style="font-size:0.95rem;color:#4A5568;line-height:1.6;margin-bottom:16px">
            2015 Lincoln Highway, Ste 140A Edison <br>
            NJ 08817, USA
          </p>
          <a href="tel:+17327225745" style="font-size:0.9rem;font-weight:600;color:#1891FF;text-decoration:none">+1 732 722 5745</a>
        </div>

      </div>
      
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <!-- Global JavaScript -->
  <script src="assets/js/script.js"></script>

</body>
</html>
