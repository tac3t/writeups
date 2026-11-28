<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Embargo Freight Solutions</title>
<style>
:root{--navy:#14213d;--gold:#e8a838;--cream:#faf8f4;--text:#2b2b2b;--muted:#6b6b6b;--light:#e5e3de}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:var(--text);background:var(--cream);line-height:1.6}
a{color:inherit;text-decoration:none}

.topstrip{background:var(--navy);padding:10px 0}
.topstrip .inner{max-width:1140px;margin:0 auto;padding:0 32px;display:flex;justify-content:space-between;align-items:center;font-size:12px;color:rgba(255,255,255,0.5)}
.topstrip a{color:var(--gold)}

.site-nav{background:#fff;box-shadow:0 1px 0 var(--light)}
.site-nav .inner{max-width:1140px;margin:0 auto;padding:0 32px;display:flex;justify-content:space-between;align-items:center}
.site-nav .brand{font-size:22px;font-weight:800;color:var(--navy);padding:18px 0;letter-spacing:-0.5px}
.site-nav .brand span{color:var(--gold)}
.site-nav ul{display:flex;list-style:none;gap:8px}
.site-nav ul a{display:block;padding:18px 16px;font-size:14px;color:var(--muted);font-weight:500;position:relative;transition:color .2s}
.site-nav ul a:hover{color:var(--navy)}
.site-nav ul a:hover::after{content:'';position:absolute;bottom:0;left:16px;right:16px;height:2px;background:var(--gold)}

.hero-block{background:var(--navy);padding:80px 0;position:relative;overflow:hidden}
.hero-block::before{content:'';position:absolute;right:-80px;top:-80px;width:400px;height:400px;border-radius:50%;border:60px solid rgba(232,168,56,0.06)}
.hero-block .inner{max-width:1140px;margin:0 auto;padding:0 32px;position:relative}
.hero-block h1{font-size:44px;font-weight:300;color:#fff;line-height:1.25;max-width:620px}
.hero-block h1 strong{font-weight:800}
.hero-block p{margin-top:20px;font-size:16px;color:rgba(255,255,255,0.55);max-width:480px;line-height:1.7}
.hero-block .cta{display:inline-block;margin-top:28px;padding:14px 36px;background:var(--gold);color:var(--navy);font-size:13px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;transition:background .2s}
.hero-block .cta:hover{background:#d99a2e}

.section-wrap{max-width:1140px;margin:0 auto;padding:64px 32px}
.section-label{font-size:11px;text-transform:uppercase;letter-spacing:3px;color:var(--muted);margin-bottom:28px}

.about-grid{display:grid;grid-template-columns:1.5fr 1fr;gap:48px;align-items:start}
.about-grid h2{font-size:28px;font-weight:700;color:var(--navy);margin-bottom:16px}
.about-grid p{font-size:15px;color:var(--muted);margin-bottom:12px}
.about-sidebar{background:#fff;border:1px solid var(--light);padding:28px;border-top:3px solid var(--gold)}
.about-sidebar h3{font-size:11px;text-transform:uppercase;letter-spacing:2px;color:var(--navy);margin-bottom:16px}
.about-sidebar ul{list-style:none}
.about-sidebar li{padding:10px 0;border-bottom:1px solid #f0eeea;font-size:14px;color:var(--muted);display:flex;justify-content:space-between}
.about-sidebar li:last-child{border:none}
.about-sidebar li span{color:var(--navy);font-weight:600}

.svc-section{background:#fff;border-top:1px solid var(--light);border-bottom:1px solid var(--light);padding:64px 0}
.svc-section .inner{max-width:1140px;margin:0 auto;padding:0 32px}
.svc-row{display:grid;grid-template-columns:repeat(3,1fr);gap:0}
.svc-item{padding:28px 24px;border-right:1px solid var(--light);border-bottom:1px solid var(--light)}
.svc-item:nth-child(3n){border-right:none}
.svc-item:nth-last-child(-n+3){border-bottom:none}
.svc-item h3{font-size:16px;font-weight:700;color:var(--navy);margin-bottom:6px}
.svc-item p{font-size:13px;color:var(--muted);line-height:1.6}

.schedules-section{background:var(--cream)}
.schedule-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.schedule-card{background:#fff;border:1px solid var(--light);padding:20px}
.schedule-card h3{font-size:15px;color:var(--navy);margin-bottom:4px}
.schedule-card p{font-size:13px;color:var(--muted)}
.schedule-card .freq{font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--gold);font-weight:700;margin-top:8px}

.news-section{background:#fff;border-top:1px solid var(--light)}
.news-items{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px}
.news-item{border:1px solid var(--light);padding:24px}
.news-item .date{font-size:12px;color:var(--gold);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px}
.news-item h3{font-size:17px;color:var(--navy);margin-bottom:8px}
.news-item p{font-size:13px;color:var(--muted)}

.sustainability-section{background:var(--cream)}
.sus-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px}
.sus-card{background:#fff;border:1px solid var(--light);border-top:3px solid #4a7c59;padding:24px}
.sus-card h3{font-size:15px;color:var(--navy);margin-bottom:6px}
.sus-card p{font-size:13px;color:var(--muted)}

.careers-section{background:#fff;border-top:1px solid var(--light)}
.careers-lead{font-size:18px;color:var(--navy);font-weight:300;margin-bottom:24px;max-width:600px}
.role-row{display:flex;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid var(--light)}
.role-row h3{font-size:15px;color:var(--navy)}
.role-row span{font-size:13px;color:var(--muted)}

.contact-section{background:var(--cream)}
.contact-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:32px}
.contact-grid h3{font-size:15px;color:var(--navy);margin-bottom:8px}
.contact-grid p{font-size:14px;color:var(--muted);line-height:1.8}
.contact-grid a{color:var(--gold)}

.cta-strip{background:var(--navy);padding:48px 0}
.cta-strip .inner{max-width:1140px;margin:0 auto;padding:0 32px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:20px}
.cta-strip h2{font-size:26px;color:#fff;font-weight:400}
.cta-strip h2 strong{font-weight:700}
.cta-strip .btn{padding:14px 36px;background:var(--gold);color:var(--navy);font-size:13px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase}

.terms-section{border-top:1px solid var(--light);background:#fff}
.terms-section p{font-size:13px;color:var(--muted);margin-bottom:10px;max-width:700px}
.terms-section a{color:var(--gold)}

.db-offline{background:#fff3cd;border:1px solid #e8d48a;padding:16px 20px;font-size:14px;color:#856404;margin-bottom:24px}
.db-offline strong{color:#664d03}

footer{background:var(--navy);padding:48px 0 0}
footer .inner{max-width:1140px;margin:0 auto;padding:0 32px}
footer .cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:32px;padding-bottom:32px;border-bottom:1px solid rgba(255,255,255,0.08)}
footer .cols h4{font-size:10px;text-transform:uppercase;letter-spacing:2px;color:rgba(255,255,255,0.3);margin-bottom:14px}
footer .cols a{display:block;color:rgba(255,255,255,0.5);font-size:13px;margin-bottom:6px;transition:color .2s}
footer .cols a:hover{color:var(--gold)}
footer .cols address{font-style:normal;color:rgba(255,255,255,0.5);font-size:13px;line-height:1.8}
footer .legal{padding:20px 0;font-size:11px;color:rgba(255,255,255,0.25)}
footer .legal a{color:var(--gold)}

@media(max-width:900px){
  .about-grid{grid-template-columns:1fr}
  .svc-row{grid-template-columns:1fr}
  .svc-item{border-right:none}
  .svc-item:last-child{border-bottom:none}
}
@media(max-width:640px){
  .topstrip .inner{flex-direction:column;gap:4px;text-align:center}
  .site-nav .inner{flex-direction:column;gap:0}
  .site-nav ul{gap:0;flex-wrap:wrap;justify-content:center}
  .hero-block{padding:48px 0}
  .hero-block h1{font-size:30px}
  .section-wrap{padding:40px 20px}
  .svc-section .inner{padding:0 20px}
  .cta-strip .inner{padding:0 20px;flex-direction:column;text-align:center}
  footer .inner{padding:0 20px}
}
</style>
</head>
<body>

<div class="topstrip">
  <div class="inner">
    <span>Europoort Terminal, Rotterdam &middot; <a href="tel:+31107984200">+31 10 798 4200</a></span>
    <span><a href="#contact">Contact us</a> &middot; <a href="#schedules">Vessel schedule</a></span>
  </div>
</div>

<nav class="site-nav">
  <div class="inner">
    <div class="brand">Embargo<span>.</span></div>
    <ul>
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#schedules">Schedules</a></li>
      <li><a href="#news">News</a></li>
      <li><a href="#rates">Rates</a></li>
      <li><a href="#careers">Careers</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </div>
</nav>

<section class="hero-block">
  <div class="inner">
    <h1><strong>Forwarding with conviction</strong> since 1987</h1>
    <p>Independent freight forwarder connecting Europe, Asia and the Americas. Privately held, operationally transparent, and built on relationships that outlast contracts.</p>
    <a href="#contact" class="cta">Get a rate quote</a>
  </div>
</section>

<div class="section-wrap" id="about">
  <div class="about-grid">
    <div>
      <h2>A different kind of forwarder</h2>
      <p>Embargo was founded in Rotterdam in 1987 with a single office and three trade lanes. Nearly four decades on, we remain independently owned and operate from the same port city that shaped our approach to logistics: direct, efficient, and dependable.</p>
      <p>We handle freight for manufacturers, commodity traders and industrial suppliers who value accuracy over automation. Our clients know who answers the phone and who is responsible for their cargo.</p>
    </div>
    <div class="about-sidebar">
      <h3>Company</h3>
      <ul>
        <li>Founded <span>1987</span></li>
        <li>Headquarters <span>Rotterdam, NL</span></li>
        <li>Ownership <span>Private (family held)</span></li>
        <li>Offices <span>NL, SG, US, CN</span></li>
        <li>Certifications <span>AEO-F, ISO 9001</span></li>
        <li>IATA <span>Accredited agent</span></li>
      </ul>
    </div>
  </div>
</div>

<section class="svc-section" id="services">
  <div class="inner">
    <div class="section-label">Services</div>
    <div class="svc-row">
      <div class="svc-item"><h3>Ocean FCL</h3><p>Full container on all major east-west lanes. Fixed-day departures from Rotterdam, Hamburg and Antwerp.</p></div>
      <div class="svc-item"><h3>Ocean LCL</h3><p>Consolidated cargo with weekly cutoffs. CFS facilities at Maasvlakte and Singapore Jurong.</p></div>
      <div class="svc-item"><h3>Air Freight</h3><p>Standard, express and charter. Schiphol gateway with dedicated handling for hazmat and oversized.</p></div>
      <div class="svc-item"><h3>Road &amp; Rail</h3><p>European FTL and groupage. Rail shuttle to Duisburg, Basel and Warsaw.</p></div>
      <div class="svc-item"><h3>Customs</h3><p>Import and export clearance, tariff advisory, preferential origin management, sanctions screening.</p></div>
      <div class="svc-item" id="warehousing"><h3>Warehousing</h3><p>Bonded and non-bonded storage at Rotterdam. Pick, pack and VAL services. WMS integration.</p></div>
    </div>
  </div>
</section>

<div class="section-wrap schedules-section" id="schedules">
  <div class="section-label">Sailing schedules</div>
  <div class="schedule-grid">
    <div class="schedule-card"><h3>Rotterdam &#8212; Shanghai</h3><p>Ocean FCL, 28 days transit</p><div class="freq">Weekly, Thursday cutoff</div></div>
    <div class="schedule-card"><h3>Rotterdam &#8212; Houston</h3><p>Ocean FCL, 14 days transit</p><div class="freq">Weekly, Tuesday cutoff</div></div>
    <div class="schedule-card"><h3>Rotterdam &#8212; Singapore</h3><p>Ocean FCL, 21 days transit</p><div class="freq">Weekly, Wednesday cutoff</div></div>
    <div class="schedule-card"><h3>Antwerp &#8212; Santos</h3><p>Ocean FCL, 18 days transit</p><div class="freq">Fortnightly, Monday cutoff</div></div>
    <div class="schedule-card"><h3>Hamburg &#8212; Busan</h3><p>Ocean FCL, 32 days transit</p><div class="freq">Weekly, Friday cutoff</div></div>
    <div class="schedule-card"><h3>Schiphol &#8212; Hong Kong</h3><p>Air cargo, 2 days transit</p><div class="freq">Daily, 14:00 CET cutoff</div></div>
  </div>
</div>

<div class="section-wrap news-section" id="news">
  <div class="section-label">News &amp; advisories</div>
  <div class="news-items">
    <div class="news-item">
      <div class="date">October 2026</div>
      <h3>Port congestion advisory &#8212; Rotterdam</h3>
      <p>Vessel delays expected through November due to terminal maintenance at ECT Delta. Rerouting through Antwerp where possible. Contact your operations coordinator for updated ETAs.</p>
    </div>
    <div class="news-item">
      <div class="date">September 2026</div>
      <h3>Updated customs clearance workflow</h3>
      <p>HS code validation now mandatory for all EU-bound containers under the revised Union Customs Code. Ensure commercial invoices include 8-digit tariff codes from 1 October.</p>
    </div>
    <div class="news-item">
      <div class="date">August 2026</div>
      <h3>Q4 capacity planning</h3>
      <p>Peak season rates locked through December on all major east-west lanes. Spot quotes available for ad-hoc volumes. Contact operations for allocation requests.</p>
    </div>
  </div>
</div>

<div class="section-wrap sustainability-section" id="sustainability">
  <div class="section-label">Sustainability</div>
  <div class="sus-grid">
    <div class="sus-card"><h3>Carbon measurement</h3><p>Scope 1, 2 and 3 emissions tracked per shipment using the GLEC framework. Carbon data on every invoice since 2024.</p></div>
    <div class="sus-card"><h3>Modal shift</h3><p>Rail alternatives on all European routes where transit time allows. Duisburg and Basel rail shuttles cut road kilometres by 70% on average.</p></div>
    <div class="sus-card"><h3>Reporting</h3><p>Annual sustainability report published each March. ISO 14001 certified since 2019. Clean Cargo Working Group member.</p></div>
  </div>
</div>

<div class="section-wrap careers-section" id="careers">
  <div class="section-label">Careers</div>
  <p class="careers-lead">We hire people who take ownership of cargo the way our clients do: personally.</p>
  <div class="role-row"><h3>Operations Coordinator</h3><span>Rotterdam</span></div>
  <div class="role-row"><h3>Customs Specialist</h3><span>Rotterdam</span></div>
  <div class="role-row"><h3>Sea Freight Pricing Analyst</h3><span>Rotterdam</span></div>
  <div class="role-row"><h3>Business Development Manager</h3><span>Singapore</span></div>
  <div class="role-row"><h3>Warehouse Supervisor</h3><span>Maasvlakte</span></div>
</div>

<div class="section-wrap" id="rates" style="background:#fff;border-top:1px solid var(--light)">
  <div class="section-label">Current rates</div>
  <div class="db-offline"><strong>Notice:</strong> Rate schedule temporarily unavailable. Database migration in progress. Contact <a href="mailto:operations@embargo.htb" style="color:#664d03;text-decoration:underline">operations@embargo.htb</a> for current quotes.</div>

  <div class="section-label">Rate enquiry</div>
  <div class="db-offline"><strong>Maintenance:</strong> Online enquiry form temporarily offline while we complete a system migration. Please email <a href="mailto:enquiries@embargo.htb" style="color:#664d03;text-decoration:underline">enquiries@embargo.htb</a> or call +31 10 798 4200.</div>
</div>

<section class="cta-strip">
  <div class="inner">
    <h2><strong>Ready</strong> to move cargo?</h2>
    <a href="mailto:operations@embargo.htb" class="btn">Contact operations</a>
  </div>
</section>

<div class="section-wrap contact-section" id="contact">
  <div class="section-label">Contact</div>
  <div class="contact-grid">
    <div><h3>Headquarters</h3><p>Europoort Terminal<br>Maasvlakte 2, 3199 LM<br>Rotterdam, Netherlands</p></div>
    <div><h3>Phone &amp; email</h3><p><a href="tel:+31107984200">+31 10 798 4200</a><br><a href="mailto:operations@embargo.htb">operations@embargo.htb</a><br><a href="mailto:enquiries@embargo.htb">enquiries@embargo.htb</a></p></div>
    <div><h3>Singapore</h3><p>10 Anson Road, #22-08<br>International Plaza<br>Singapore 079903</p></div>
    <div><h3>Houston</h3><p>1300 Post Oak Blvd, Suite 1820<br>Houston, TX 77056<br>United States</p></div>
  </div>
</div>

<div class="section-wrap terms-section" id="terms">
  <div class="section-label">Legal</div>
  <p>All freight services subject to Embargo Freight Solutions B.V. General Terms and Conditions of Carriage (rev. January 2026). Liability limited under the CMR Convention, Montreal Convention or Hague-Visby Rules as applicable to the mode of transport.</p>
  <p>Personal data processed under GDPR (EU) 2016/679. Data subject requests: <a href="mailto:privacy@embargo.htb">privacy@embargo.htb</a>.</p>
</div>

<footer>
  <div class="inner">
    <div class="cols">
      <div><h4>Headquarters</h4><address>Europoort Terminal<br>Maasvlakte 2, 3199 LM<br>Rotterdam, Netherlands<br><a href="tel:+31107984200">+31 10 798 4200</a></address></div>
      <div><h4>Company</h4><a href="#about">About Embargo</a><a href="#sustainability">Sustainability</a><a href="#careers">Careers</a><a href="#news">News</a></div>
      <div><h4>Resources</h4><a href="#schedules">Sailing schedules</a><a href="#contact">Rate enquiry</a><a href="#services">Incoterms guide</a><a href="#services">HS code lookup</a></div>
      <div><h4>Legal</h4><a href="#terms">Terms of carriage</a><a href="#terms">Privacy policy</a></div>
    </div>
    <div class="legal">&copy; 2026 Embargo Freight Solutions B.V. &middot; KvK 72031948 &middot; VAT NL862137405B01 &middot; <a href="#terms">Terms</a> &middot; <a href="#terms">Privacy</a></div>
  </div>
</footer>

</body>
</html>
