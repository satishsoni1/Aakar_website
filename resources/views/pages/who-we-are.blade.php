@extends('layouts.app')

@section('title', 'Who Are We | Aakar Architects & Consultants')

@section('content')

<div class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="page-hero-photo" style="background-image:url('{{ asset('images/hero-glass.jpg') }}')"></div>
  <div class="page-hero-grid"></div><div class="page-hero-accent"></div>
  <div class="container">
    <p class="page-hero-eyebrow reveal">About the Firm</p>
    <h1 class="page-hero-h1 reveal d1">A <em>Single Window</em><br>Consultant</h1>
    <p class="page-hero-desc reveal d2">Simplifying and expediting the approval process for real estate projects within Mumbai Metropolitan Region &mdash; bridging developers and authorities since 2005.</p>
  </div>
</div>

<!-- CORE DESCRIPTION -->
<section class="sect bg-2">
  <div class="container">
    <div class="split-3-2">
      <div>
        <p class="section-label reveal">Who We Are</p>
        <h2 class="section-h2 reveal d1">We Combine <em>Innovation</em><br>with Regulatory Mastery</h2>
        <p class="section-intro reveal d2" style="margin-top:24px">At Aakar, we combine the technology and innovation of developers with our timeliness in procuring necessary approvals from different authorities. We have excellent tie-ups with almost all the government authorities that grant necessary approvals to real estate projects.</p>
        <p class="section-intro reveal d3" style="margin-top:16px">Our values make us different and stand out from what's currently being provided in the market. Through a collaborative and integrated approach, our small yet highly motivated team aims to be transparent throughout the process, while adequately knowing client needs, being trustworthy and getting work done at the required speed.</p>
        <p class="section-intro reveal d4" style="margin-top:16px">Founded in 2005, Aakar has grown from a team of 5 members occupying 300 sq.ft to 45 members in a 4,000 sq.ft office &mdash; a testament to consistent delivery and client trust over two decades.</p>

        <div style="margin-top:48px">
          <div class="list-item reveal">
            <span class="list-num">01</span>
            <div><div class="list-title">Transparency</div><p class="list-desc">We maintain clear communication with clients at every stage of the approval process, eliminating ambiguity.</p></div>
          </div>
          <div class="list-item reveal d1">
            <span class="list-num">02</span>
            <div><div class="list-title">Trust</div><p class="list-desc">Decades of trusted relationships with both clients and civic authorities form the bedrock of our practice.</p></div>
          </div>
          <div class="list-item reveal d2">
            <span class="list-num">03</span>
            <div><div class="list-title">Speed</div><p class="list-desc">Optimised approval timelines directly reduce your project's carrying costs &mdash; we treat time as your most valuable resource.</p></div>
          </div>
          <div class="list-item reveal d3">
            <span class="list-num">04</span>
            <div><div class="list-title">Collaboration</div><p class="list-desc">We work collectively with all stakeholders &mdash; clients, government authorities, IPCs, architects, master planners and urban planners.</p></div>
          </div>
        </div>
      </div>

      <div>
        <p class="section-label reveal">Our Growth</p>
        <div style="border:1px solid var(--border-2);background:var(--ink-3);padding:40px;margin-bottom:24px" class="reveal d1">
          <div style="margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--border-2)">
            <div class="growth-label">2005 &mdash; Inception</div>
            <div style="font-family:var(--ff-head);font-size:32px;font-weight:300;color:var(--text)">5 Members</div>
            <div style="font-size:14.5px;color:var(--muted);font-weight:400;margin-top:4px">300 sq.ft office &middot; Vile Parle East</div>
          </div>
          <div style="text-align:center;margin:0 0 28px;font-family:var(--ff-mono);font-size:20px;color:var(--gold-dim)">&darr;</div>
          <div>
            <div class="growth-label">Today</div>
            <div style="font-family:var(--ff-head);font-size:32px;font-weight:300;color:var(--text)">45 Members</div>
            <div style="font-size:14.5px;color:var(--muted);font-weight:400;margin-top:4px">4,000 sq.ft office &middot; Vile Parle East, Mumbai</div>
          </div>
        </div>

        <p class="section-label reveal d2">Our Authority Network</p>
        <p class="section-intro reveal d3" style="margin-bottom:16px">Aakar has established working relationships with all major civic bodies approving real estate projects:</p>
        <div class="auth-grid reveal d3">
          @foreach (['MCGM','SRA','MOEF','MCZMA','HRC','U.D. Housing','MMRDA','MHADA','Collector','PEATA','BMC'] as $auth)
            <span class="auth-tag">{{ $auth }}</span>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROJECT TYPES -->
<section class="sect bg-1">
  <div class="container">
    <p class="section-label reveal">Our Specialisations</p>
    <h2 class="section-h2 reveal d1" style="margin-bottom:60px">Project <em>Categories</em></h2>
    <div class="card-grid-2">
      <div class="card reveal"><span class="card-num">01</span><h3 class="card-title">Residential Projects</h3><p class="card-desc">Housing societies, towers, bungalows and plotted developments. Full building plan approvals from concept to Occupancy Certificate.</p></div>
      <div class="card reveal d1"><span class="card-num">02</span><h3 class="card-title">Commercial &amp; Office</h3><p class="card-desc">Corporate parks, retail complexes, hotels, mixed-use commercial developments and IT/ITES parks across MMR.</p></div>
      <div class="card reveal d2"><span class="card-num">03</span><h3 class="card-title">Cluster &amp; SRA Projects</h3><p class="card-desc">Slum Rehabilitation Authority schemes and cluster redevelopment under DC Regulation 33/10 across Mumbai.</p></div>
      <div class="card reveal d3"><span class="card-num">04</span><h3 class="card-title">Textile Mill Redevelopment</h3><p class="card-desc">Specialised advisory for former mill lands under NTC and private developer frameworks with heritage considerations.</p></div>
      <div class="card reveal d4"><span class="card-num">05</span><h3 class="card-title">BKC &amp; SPA Projects</h3><p class="card-desc">Bandra Kurla Complex and Special Planning Authority zone projects with unique multi-authority regulatory requirements.</p></div>
      <div class="card reveal d5"><span class="card-num">06</span><h3 class="card-title">TMC &amp; MMR Region</h3><p class="card-desc">Projects under Thane Municipal Corporation and broader Mumbai Metropolitan Region planning jurisdictions.</p></div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <p class="section-label reveal">Work With Us</p>
    <h2 class="section-h2 reveal d1">Ready to <em>Partner</em>?</h2>
    <div class="cta-btns reveal d2">
      <a href="{{ route('contact') }}" class="btn-primary">Get in Touch</a>
      <a href="{{ route('at-aakar') }}" class="btn-ghost">Meet Our Team &rarr;</a>
    </div>
  </div>
</section>

@endsection
