@extends('layouts.app')

@section('title', 'Aakar Architects & Consultants | Mumbai')

@section('content')

<!-- HERO -->
<section id="hero">
  <div class="hero-bg"></div>
  {{-- Optional hero photo: drop public/images/hero.jpg to enable --}}
  @if (file_exists(public_path('images/hero.jpg')))
    <div class="hero-photo" style="background-image:url('{{ asset('images/hero.jpg') }}')"></div>
  @endif
  <div class="hero-grid"></div>
  <div class="hero-glow"></div><div class="hero-glow-2"></div>
  <div class="hero-stats">
    <div><div class="stat-num">2005</div><div class="stat-label">Established</div></div>
    <div><div class="stat-num">45</div><div class="stat-label">Team Members</div></div>
    <div><div class="stat-num">500+</div><div class="stat-label">Projects</div></div>
  </div>
  <p class="hero-eyebrow reveal">Single Window Consultant &middot; Mumbai Metropolitan Region &middot; Est. 2005</p>
  <h1 class="hero-h1 reveal d1">Navigating<br><em>Regulatory</em><br>Complexity.</h1>
  <p class="hero-desc reveal d2">Aakar bridges developers and civic authorities &mdash; simplifying the approval process for real estate projects across Mumbai and beyond.</p>
  <div class="hero-actions reveal d3">
    <a href="{{ route('what-we-do') }}" class="btn-primary">Our Services</a>
    <a href="{{ route('contact') }}" class="btn-ghost">Get in Touch</a>
  </div>
  <div class="hero-scroll reveal d4"><div class="scroll-line"></div><span>Scroll</span></div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee-track">
    @php($tags = ['Liaisoning Consultancy','Building Approvals','Regulatory Compliance','SRA Projects','MCGM · MMRDA · MHADA','Due Diligence','NOC Procurement','Mumbai Metropolitan Region'])
    @foreach (array_merge($tags, $tags) as $tag)
      <span class="marquee-item"><span>&#10022;</span>{{ $tag }}</span>
    @endforeach
  </div>
</div>

<!-- ABOUT -->
<section class="sect bg-2">
  <div class="container">
    <div class="split">
      <div>
        <p class="section-label reveal">About Aakar</p>
        <h2 class="section-h2 reveal d1">Two <em>Decades</em> of<br>Earned Trust</h2>
        <p class="section-intro reveal d2" style="margin-top:24px">Founded in 2005, Aakar Architects &amp; Consultants is a single window consultant simplifying the approval process for real estate projects within the Mumbai Metropolitan Region.</p>
        <p class="section-intro reveal d3" style="margin-top:16px">We combine technology, innovation and deep government relationships with timeliness in procuring necessary approvals from MCGM, SRA, MOEF, MCZMA, HRC, U.D. Housing, MMRDA, MHADA, and the Collector's office.</p>
        <p class="section-intro reveal d4" style="margin-top:16px">Our values &mdash; transparency, trust, and speed &mdash; make us different from what's currently available in the market.</p>
        <a href="{{ route('who-we-are') }}" class="btn-ghost reveal d5" style="margin-top:32px">Know More &rarr;</a>
      </div>
      <div class="reveal d2">
        <p class="section-label">Our Growth Story</p>
        <div class="about-growth">
          <div class="growth-row">
            <div class="growth-year">2005</div>
            <div class="growth-details"><div class="growth-main">5 Professionals</div><div class="growth-sub">300 sq.ft &middot; Inception</div></div>
          </div>
          <div class="growth-row" style="padding:20px 0">
            <div style="width:100%;height:1px;background:linear-gradient(to right,var(--gold-dim),transparent)"></div>
          </div>
          <div class="growth-row">
            <div class="growth-year">Today</div>
            <div class="growth-details"><div class="growth-main">45 Professionals</div><div class="growth-sub">4,000 sq.ft &middot; Vile Parle East</div></div>
          </div>
        </div>
        <div class="pillar-grid">
          <div class="pillar"><span class="pillar-num">01 &mdash;</span><div class="pillar-title">Single Window</div><p class="pillar-desc">One contact for all approvals across multiple authorities.</p></div>
          <div class="pillar"><span class="pillar-num">02 &mdash;</span><div class="pillar-title">Code Compliance</div><p class="pillar-desc">In-depth knowledge of DCR, NBC &amp; local authority regulations.</p></div>
          <div class="pillar"><span class="pillar-num">03 &mdash;</span><div class="pillar-title">Risk Mitigation</div><p class="pillar-desc">Early identification of regulatory hurdles before they escalate.</p></div>
          <div class="pillar"><span class="pillar-num">04 &mdash;</span><div class="pillar-title">Cost Optimised</div><p class="pillar-desc">Compressed approval timelines reduce overall project costs.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES OVERVIEW -->
<section class="sect bg-1">
  <div class="container">
    <div class="flex-head">
      <div>
        <p class="section-label reveal">What We Do</p>
        <h2 class="section-h2 reveal d1">Our <em>Services</em></h2>
      </div>
      <a href="{{ route('what-we-do') }}" class="btn-ghost reveal d2">View All Services &rarr;</a>
    </div>
    <div class="card-grid-3">
      <a href="{{ route('what-we-do') }}#consultation" class="card reveal">
        <span class="card-num">01</span>
        <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M9 12h6M9 16h6M9 8h3M3 6l3-3h12l3 3v15H3V6z"/></svg></div>
        <h3 class="card-title">Consultation &amp; Advisory</h3>
        <p class="card-desc">Market analysis, regulatory frameworks, land surveying &amp; project design consultation.</p>
        <span class="card-arrow">&#8599;</span>
      </a>
      <a href="{{ route('what-we-do') }}#land-nocs" class="card reveal d1">
        <span class="card-num">02</span>
        <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></div>
        <h3 class="card-title">Land NOCs &amp; Approvals</h3>
        <p class="card-desc">Collector's NOC, CLU, Layout Approval, Zoning, Building Plan Approval &amp; more.</p>
        <span class="card-arrow">&#8599;</span>
      </a>
      <a href="{{ route('what-we-do') }}#operational" class="card reveal d2">
        <span class="card-num">03</span>
        <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
        <h3 class="card-title">Operational Clearances</h3>
        <p class="card-desc">CTO, Occupation Clearance, Building Completion, Municipal Approval &amp; utilities.</p>
        <span class="card-arrow">&#8599;</span>
      </a>
      <a href="{{ route('what-we-do') }}#revenue" class="card reveal d3">
        <span class="card-num">04</span>
        <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <h3 class="card-title">Revenue Documents</h3>
        <p class="card-desc">Jamabandi, Khewat-Khatoni, 7/12 Extract, Chitta Patta, FMB, FSR &amp; RSR copies.</p>
        <span class="card-arrow">&#8599;</span>
      </a>
      <a href="{{ route('what-we-do') }}#govt-nocs" class="card reveal d4">
        <span class="card-num">05</span>
        <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></div>
        <h3 class="card-title">Government NOCs</h3>
        <p class="card-desc">Agriculture, Forest, Fire, Airport, Environment Clearance, Highway, CTE &amp; more.</p>
        <span class="card-arrow">&#8599;</span>
      </a>
      <a href="{{ route('expertise') }}" class="card reveal d5">
        <span class="card-num">06</span>
        <div class="card-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
        <h3 class="card-title">Regulatory Expertise</h3>
        <p class="card-desc">Specialist adviser and facilitator between all stakeholders across the entire project lifecycle.</p>
        <span class="card-arrow">&#8599;</span>
      </a>
    </div>
  </div>
</section>

<!-- CLIENTS -->
<section class="sect-sm bg-2 bordered-top">
  <div class="container">
    <div class="flex-head" style="margin-bottom:40px">
      <div>
        <p class="section-label reveal">Trusted By</p>
        <h2 class="section-h2 reveal d1">45+ Leading <em>Developers</em></h2>
      </div>
      <a href="{{ route('clients-projects') }}" class="btn-ghost reveal d2">All Clients &amp; Projects &rarr;</a>
    </div>
  </div>
  @include('partials.client-bar', ['clients' => $clients])
</section>

<!-- METRICS -->
<section class="metrics-strip">
  <div class="container">
    <div class="metrics-grid">
      <div class="metric reveal"><div class="metric-num">2005</div><div class="metric-label">Year Established</div></div>
      <div class="metric reveal d1"><div class="metric-num">45<span class="metric-unit">+</span></div><div class="metric-label">Team Members</div></div>
      <div class="metric reveal d2"><div class="metric-num">500<span class="metric-unit">+</span></div><div class="metric-label">Projects Delivered</div></div>
      <div class="metric reveal d3"><div class="metric-num">9<span class="metric-unit">+</span></div><div class="metric-label">Civic Authorities</div></div>
    </div>
  </div>
</section>

<!-- TEAM TEASER -->
<section class="sect bg-1">
  <div class="container">
    <div class="flex-head">
      <div>
        <p class="section-label reveal">At Aakar</p>
        <h2 class="section-h2 reveal d1">The People <em>Behind</em> Aakar</h2>
      </div>
      <a href="{{ route('at-aakar') }}" class="btn-ghost reveal d2">Meet the Team &rarr;</a>
    </div>
    <div class="team-teaser-grid">
      <div class="team-mini reveal">
        <div class="team-mini-init"><span>UP</span></div>
        <h3 class="team-mini-name">Mr. Umeshchandra K. Powar</h3>
        <span class="team-mini-role">Founder &amp; Partner &middot; B.E. (Civil)</span>
        <p class="team-mini-bio">23+ years of MCGM experience. PEATA member. Expert in Redevelopment, HRC, Heritage, DP Department approvals.</p>
      </div>
      <div class="team-mini reveal d1">
        <div class="team-mini-init"><span>AP</span></div>
        <h3 class="team-mini-name">Mr. Ameet G. Pawar</h3>
        <span class="team-mini-role">Partner &middot; Architect</span>
        <p class="team-mini-bio">11+ years. PEATA &amp; IIA member. Specialist in DC Regulations 33/1 &amp; 33/24 at Bandra &amp; Kandivali BP departments.</p>
      </div>
      <div class="team-mini reveal d2">
        <div class="team-mini-init"><span>JP</span></div>
        <h3 class="team-mini-name">Mr. Jitendra B. Patel</h3>
        <span class="team-mini-role">Partner &middot; Civil Engineer</span>
        <p class="team-mini-bio">12+ years. PEATA member. Expert in SRA approvals under DC Regulation 33/10 across Mumbai.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container">
    <p class="section-label reveal">Begin Your Project</p>
    <h2 class="section-h2 reveal d1">Ready to <em>Simplify</em><br>Your Approvals?</h2>
    <p class="section-intro reveal d2" style="max-width:480px;margin:20px auto 0">Reach out to Aakar today and let our team navigate the regulatory landscape on your behalf.</p>
    <div class="cta-btns reveal d3">
      <a href="{{ route('contact') }}" class="btn-primary">Contact Us</a>
      <a href="{{ route('clients-projects') }}#projects" class="btn-ghost">View Our Projects</a>
    </div>
  </div>
</section>

@endsection
