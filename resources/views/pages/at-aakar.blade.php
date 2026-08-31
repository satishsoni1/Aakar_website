@extends('layouts.app')

@section('title', 'At Aakar | Founder, Partners & Team')

@section('content')

<div class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="page-hero-photo" style="background-image:url('{{ asset('images/projects/p6.jpg') }}')"></div>
  <div class="page-hero-grid"></div><div class="page-hero-accent"></div>
  <div class="container">
    <p class="page-hero-eyebrow reveal">Our People</p>
    <h1 class="page-hero-h1 reveal d1">The <em>Expertise</em><br>Behind Aakar</h1>
    <p class="page-hero-desc reveal d2">A team built on decades of regulatory experience, deep authority relationships, and a shared commitment to client-first service.</p>
  </div>
</div>

<!-- FOUNDER -->
<section id="founder" class="sect bg-2">
  <div class="container">
    <p class="section-label reveal">Founder</p>
    <h2 class="section-h2 reveal d1" style="margin-bottom:56px">The <em>Visionary</em> Behind the Firm</h2>
    <div class="m-stack" style="display:grid;grid-template-columns:1fr 1.5fr;gap:1px;border:1px solid var(--border-2)">
      <div class="person-card reveal">
        <div class="person-initials"><span>UP</span></div>
        <div class="person-name">Mr. Umeshchandra K. Powar</div>
        <span class="person-role">Founder &amp; Partner</span>
        <div class="person-cred">B.E. (Civil) &middot; PEATA Member &middot; 23+ Years MCGM</div>
        <div class="person-tags">
          <span class="person-tag">B.E. Civil</span>
          <span class="person-tag">PEATA</span>
          <span class="person-tag">MCGM Veteran</span>
          <span class="person-tag">Founder 2005</span>
        </div>
      </div>
      <div class="person-card reveal d1">
        <p class="person-bio">Mr. Umesh has worked for over 23 years, in various capacities, with the Municipal Corporation of Greater Mumbai (MCGM). This unparalleled insider knowledge forms the cornerstone of Aakar's regulatory edge.</p>
        <p class="person-bio" style="margin-top:16px">Since the firm's inception in 2005, Mr. Umesh has used his rich experience to decipher and simplify the approval processes for clients across all scales of development &mdash; from single residential projects to large-scale redevelopments spanning millions of square feet.</p>
        <p class="person-bio" style="margin-top:16px">From humble beginnings managing a small team, he has taken huge strides in leading 45 professionals from different walks of life. His focus remains fixed on delivering quality with purpose &mdash; every single time.</p>

        <div style="margin-top:28px;padding-top:24px;border-top:1px solid var(--border-2)">
          <p class="section-label" style="margin-bottom:12px">Areas of Expertise</p>
          <div class="auth-grid">
            <span class="auth-tag">Redevelopment Proposals</span>
            <span class="auth-tag">Building Proposal Dept (Suburb &amp; City)</span>
            <span class="auth-tag">High Rise Committee (HRC)</span>
            <span class="auth-tag">Heritage Committee NOC</span>
            <span class="auth-tag">U.D. Housing Department</span>
            <span class="auth-tag">Development Plan (DP) Dept</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PARTNERS -->
<section id="partners" class="sect bg-1">
  <div class="container">
    <p class="section-label reveal">Partners</p>
    <h2 class="section-h2 reveal d1" style="margin-bottom:56px">Our <em>Leadership</em> Team</h2>
    <div class="person-grid">
      <div class="person-card reveal">
        <div class="person-initials"><span>AP</span></div>
        <div class="person-name">Mr. Ameet G. Pawar</div>
        <span class="person-role">Partner &middot; Architect</span>
        <div class="person-cred">11+ Years Experience &middot; PEATA Member &middot; IIA Member</div>
        <p class="person-bio">Mr. Ameet holds expertise in handling approvals of Redevelopment Proposals at the Bandra and Kandivali Building Proposal Departments under D.C. Regulations 33/1 and 33/24.</p>
        <p class="person-bio" style="margin-top:12px">He is also specialised in obtaining CFO (Chief Fire Officer) NOCs &mdash; a critical clearance for high-rise and mixed-use developments. His membership of both PEATA and the Indian Institute of Architects (IIA) reflects his dual competence in regulatory affairs and architectural practice.</p>
        <div class="person-tags" style="margin-top:16px">
          <span class="person-tag">Architect</span>
          <span class="person-tag">PEATA</span>
          <span class="person-tag">IIA Member</span>
          <span class="person-tag">DC Reg 33/1</span>
          <span class="person-tag">DC Reg 33/24</span>
          <span class="person-tag">CFO NOC</span>
        </div>
      </div>

      <div class="person-card reveal d1">
        <div class="person-initials"><span>JP</span></div>
        <div class="person-name">Mr. Jitendra B. Patel</div>
        <span class="person-role">Partner &middot; Civil Engineer</span>
        <div class="person-cred">12+ Years Experience &middot; PEATA Member</div>
        <p class="person-bio">Mr. Jitendra has deep expertise in handling approvals of Redevelopment Proposals at the Slum Rehabilitation Authority (SRA) under D.C. Regulation 33/10 &mdash; one of Mumbai's most complex regulatory frameworks.</p>
        <p class="person-bio" style="margin-top:12px">His 12+ years navigating SRA approvals across Mumbai have made him the firm's specialist for cluster and slum rehabilitation schemes. His PEATA membership ensures he stays at the forefront of regulatory developments.</p>
        <div class="person-tags" style="margin-top:16px">
          <span class="person-tag">Civil Engineer</span>
          <span class="person-tag">PEATA</span>
          <span class="person-tag">SRA Specialist</span>
          <span class="person-tag">DC Reg 33/10</span>
          <span class="person-tag">Redevelopment</span>
        </div>
      </div>

      <div class="person-card wide reveal d2">
        <div class="m-stack" style="display:grid;grid-template-columns:auto 1fr;gap:32px;align-items:start">
          <div>
            <div class="person-initials"><span>MP</span></div>
          </div>
          <div>
            <div class="person-name">Mrs. Manisha Umesh Powar</div>
            <span class="person-role">Partner &middot; General Office Administration</span>
            <div class="person-cred">Since Inception &middot; Finance &amp; Administration</div>
            <p class="person-bio">Since the inception of the company, Mrs. Manisha has taken care of office administration, accounts and finance &mdash; partnering with Mr. Umesh to manage one of the most important aspects of the business.</p>
            <p class="person-bio" style="margin-top:12px">Playing a vital role in administering, organising and managing resources in the most effective manner, Mrs. Manisha proactively took charge of backend tasks to iron out the daily complexities of running a growing firm. As the company has grown from 5 to 45 members, so have her responsibilities &mdash; which she continues to execute commendably.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- OUR TEAM -->
<section id="team" class="sect bg-2">
  <div class="container">
    <div class="split">
      <div>
        <p class="section-label reveal">Our Team</p>
        <h2 class="section-h2 reveal d1">45 <em>Dedicated</em><br>Professionals</h2>
        <p class="section-intro reveal d2" style="margin-top:24px">Behind our three partners is a growing team of 45 dedicated professionals &mdash; civil engineers, architects, liaisoning executives, document specialists, and administrative staff &mdash; each focused on their area of regulatory expertise.</p>
        <p class="section-intro reveal d3" style="margin-top:16px">Our team is structured to ensure that every project gets the right specialist at each stage of the approval process, from initial due diligence through to final occupancy certificate.</p>
        <a href="{{ route('contact') }}" class="btn-primary reveal d4" style="margin-top:32px">Work With Our Team &rarr;</a>
      </div>
      <div class="reveal d2">
        <div class="pillar-grid">
          <div class="pillar"><span class="pillar-num">Civil</span><div class="pillar-title">Civil Engineers</div><p class="pillar-desc">Structural and statutory compliance specialists for complex development projects.</p></div>
          <div class="pillar"><span class="pillar-num">Arch</span><div class="pillar-title">Architects</div><p class="pillar-desc">Design and regulatory interface experts ensuring plans meet all code requirements.</p></div>
          <div class="pillar"><span class="pillar-num">Docs</span><div class="pillar-title">Document Specialists</div><p class="pillar-desc">Revenue records, NOC procurement and statutory document experts.</p></div>
          <div class="pillar"><span class="pillar-num">Admin</span><div class="pillar-title">Administration</div><p class="pillar-desc">Finance, accounts and operations team keeping the firm running seamlessly.</p></div>
        </div>
        <div style="border:1px solid var(--border-2);background:var(--ink-3);padding:28px;margin-top:1px">
          <div class="growth-label" style="margin-bottom:12px">Credentials</div>
          <div class="auth-grid" style="margin-top:0">
            <span class="auth-tag">PEATA</span>
            <span class="auth-tag">IIA</span>
            <span class="auth-tag">MCGM Vetted</span>
            <span class="auth-tag">B.E. Civil</span>
            <span class="auth-tag">Licensed Architects</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <p class="section-label reveal">Join the Team</p>
    <h2 class="section-h2 reveal d1">Work With <em>Aakar</em></h2>
    <div class="cta-btns reveal d2"><a href="{{ route('contact') }}" class="btn-primary">Get in Touch</a><a href="{{ route('clients-projects') }}" class="btn-ghost">View Our Projects &rarr;</a></div>
  </div>
</section>

@endsection
