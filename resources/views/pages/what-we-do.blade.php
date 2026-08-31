@extends('layouts.app')

@section('title', 'What We Do | Aakar Architects & Consultants')

@php
$categories = [
  [
    'id' => 'consultation', 'num' => '01', 'title' => 'Consultation', 'count' => '5 services', 'open' => true,
    'intro' => 'Pre-project advisory and due diligence services that lay the groundwork for compliant, efficient development.',
    'items' => ['Market Analysis','Regulatory Affairs Frameworks','Land Surveying & Demarcation','Geo-Hydro Testing','Project Designing'],
  ],
  [
    'id' => 'land-nocs', 'num' => '02', 'title' => 'Land NOCs & Approvals', 'count' => '10 services', 'open' => false,
    'intro' => 'Procurement of all land-related permissions from district and local authorities required before development can commence.',
    'items' => ["Collector's NOC",'Patwari / Kanoongo NOC','Tehsildar / Sub-Tehsildar NOC','BDO / SDO / District Collectorate NOC','CLU – Conversion of Land Usage','Layout Approval','Zoning Approval','Building Plan Approval','Plan Alteration Re-Approval','Warehouse NOC'],
  ],
  [
    'id' => 'operational', 'num' => '03', 'title' => 'Operational Clearances & Approvals', 'count' => '9 services', 'open' => false,
    'intro' => 'Post-construction clearances and utility connections required for a building to become operational and habitable.',
    'items' => ['CTO – Consent to Operate','Building Completion Plan','Occupation Clearance (OC)','Municipal Approval','Building Tax Assessment','Water & Sewerage Connection','Electricity Connection','Street Light & Waste Disposal','Renewal of Lift Licence'],
  ],
  [
    'id' => 'revenue', 'num' => '04', 'title' => 'Revenue Department Documents', 'count' => '10 services', 'open' => false,
    'intro' => 'Procurement of land records and revenue documents from state revenue departments required for title verification and approvals.',
    'items' => ['Jamabandi / Nakal Records','Khewat-Khatoni / Khasra Numbers','7/12 Document','Chitta Patta Transfer','Adangal Extract','FMB Copy','FSR Copy','RSR Copy','Tax Receipts','TSLR Drawing & Report'],
  ],
  [
    'id' => 'govt-nocs', 'num' => '05', 'title' => 'Government NOCs', 'count' => '13 services', 'open' => false,
    'intro' => 'Statutory NOCs from sectoral government departments required to demonstrate compliance and obtain building approvals.',
    'items' => ['Agriculture & Irrigation NOC','Health NOC','Forest NOC','Geology & Mining NOC','Environment Clearance','Highway NOC','Traffic Police NOC','CTE – Consent to Establish','Fire NOC','Airport NOC','Electricity Board NOC','Water & Sewage Board NOC','Building Plan Approval / Re-Approval'],
  ],
];
@endphp

@section('content')

<div class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="page-hero-photo" style="background-image:url('{{ asset('images/projects/p2.jpg') }}')"></div>
  <div class="page-hero-grid"></div><div class="page-hero-accent"></div>
  <div class="container">
    <p class="page-hero-eyebrow reveal">Our Services</p>
    <h1 class="page-hero-h1 reveal d1">40+ <em>Specialised</em><br>Services</h1>
    <p class="page-hero-desc reveal d2">From initial land due diligence to final occupancy certificate &mdash; Aakar handles every regulatory requirement across 5 service categories.</p>
  </div>
</div>

<section class="sect bg-2">
  <div class="container">
    <div style="max-width:640px;margin-bottom:60px">
      <p class="section-label reveal">How We Work</p>
      <h2 class="section-h2 reveal d1">Your <em>Complete</em> Regulatory Partner</h2>
      <p class="section-intro reveal d2" style="margin-top:20px">Constant learning, knowledge sharing and persuasion has allowed Aakar to successfully manage the real estate arena by working collectively with all relevant stakeholders. Click any category below to explore the full scope of our services.</p>
    </div>

    @foreach ($categories as $i => $cat)
      <div id="{{ $cat['id'] }}" class="service-cat reveal @if($cat['open']) open @endif @if($i) d{{ min($i,5) }} @endif">
        <div class="service-cat-head" onclick="aakarToggleService(this)">
          <div class="service-cat-left">
            <span class="service-cat-num">{{ $cat['num'] }}</span>
            <span class="service-cat-title">{{ $cat['title'] }}</span>
            <span class="service-cat-count">{{ $cat['count'] }}</span>
          </div>
          <span class="service-cat-toggle">+</span>
        </div>
        <div class="service-cat-body">
          <p class="service-cat-intro">{{ $cat['intro'] }}</p>
          <div class="service-sublist">
            @foreach ($cat['items'] as $item)
              <div class="service-sub-item">{{ $item }}</div>
            @endforeach
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <p class="section-label reveal">Get Started</p>
    <h2 class="section-h2 reveal d1">Need a Specific <em>Approval</em>?</h2>
    <p class="section-intro reveal d2" style="max-width:480px;margin:16px auto 0">Tell us about your project and we'll outline exactly which services apply and how we can fast-track the process.</p>
    <div class="cta-btns reveal d3"><a href="{{ route('contact') }}" class="btn-primary">Discuss Your Project</a><a href="{{ route('expertise') }}" class="btn-ghost">Our Expertise &rarr;</a></div>
  </div>
</section>

@endsection
