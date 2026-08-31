@extends('layouts.app')

@section('title', 'Clients & Projects | Aakar Architects & Consultants')

@php
$clientList = [
  'Shapoorji Pallonji','Godrej Properties','TATA / Richa Realtors','Mahindra Lifespace','Runwal Group',
  'Kanakia Spaces','Ajmera MK Group','Ruparel Realty','D.B. Realty','Brookfield',
  'Phoenix Mills','Rockfort / Leela Hotel','Fairmont Hotel (Shrem)','Sunteck Realty','HubTown',
  'Kolte Patil Developers','Neptune Group','Lakhani Builders','Sugee Developer','Tridhaatu / Rustomjee',
  'Satellite Group','Naman Developer','Ornate Spaces','Onesound Infraprojects','Ashwin Seth (Montana)',
  'Evershine Construction','Grace Properties','Royal Realtors','Pashmina Developers','Dynamix Construction',
  'Shah Housecon','Swaroop Constructions','Ashoka Developers','Shreeji Constructions','Dharati Nirman',
  'Future Group','Karmvir Hotel','Raptokos Brett & Co.','HBS Developers','Dheeraj + Atul Projects',
];

// [client, location, category, area]
$projects = [
  ['Shapoorji Pallonji Group','Juhu','Residential','11.00'],
  ['Godrej Properties SN-1','Chembur','Residential','16.00'],
  ['TATA / Richa Realtors','Chembur','Residential','65.00'],
  ['Mahindra Lifespace — Vivante','Andheri (E)','Residential','4.00'],
  ['Runwal Forest','Kanjur','Residential','40.00'],
  ['Runwal Green (Partly Completed)','Nahur','Residential','75.50'],
  ['Kanakia Spaces Pvt. Ltd.','Kanjur / Mahim','Residential','25.00'],
  ['Ashwin Seth — Montana','Mulund / Andheri','Residential','26.80'],
  ['Rakesh Jhunjhunwala','Malabar Hill','Residential','1.50'],
  ['Naman Developer','Matunga / Andheri','Residential','15.00'],
  ['Sugee Developer — Sasmira','Worli / Dadar','Residential','16.00'],
  ['Sunteck','Goregaon (W)','Residential','9.50'],
  ['Lakhani Builders','Chembur / Santacruz','Residential','17.00'],
  ['Kolte Patil Developers','Dahisar (W)','Residential','3.10'],
  ['Neptune','Mulund','Residential','2.20'],
  ['Satellite Group','Chembur / Mulund','Residential','13.00'],
  ['HubTown','Walkeshwar','Residential','1.00'],
  ['Hubtown — Rising City','Ghatkopar','Residential','82.00'],
  ['Dheeraj + Atul Projects','Juhu','Residential','2.00'],
  ['HBS','Worli / Hajiali','Residential','8.00'],
  ['Tridhaatu Moriya (Rustomjee)','Chembur','Residential','4.50'],
  ['Onesound Infraprojects','Andheri (E)','Residential','23.00'],
  ['Ornate Spaces Pvt. Ltd.','Oshiwara','Residential','20.50'],
  ['Kanakia Spaces Realty','Andheri (E)','SRA','16.20'],
  ['Ajmera (MK Group)','Kandivali (E)','SRA','20.00'],
  ['Ruparel Realty','Kandivali / Chembur / Sewri','SRA','16.00'],
  ['Royal Realtors','Malad (E)','SRA','3.10'],
  ['D.B. Realty','Chandivali','SRA','83.50'],
  ['Evershine Construction Co.','Andheri (E)','SRA','8.90'],
  ['Shreeji Constructions','Kandivali (W)','SRA','4.00'],
  ['Dharati Nirman Builders','Kandivali (W)','SRA','4.00'],
  ['Dynamix Construction Developers','Malad (E)','SRA','5.00'],
  ['Shah Housecon Pvt. Ltd.','Malad (E)','SRA','5.00'],
  ['Grace Properties Pvt. Ltd.','Bandra (W)','SRA','24.75'],
  ['Swaroop Constructions','Bhandup (W)','SRA','7.80'],
  ['Ashoka Developers','Ghatkopar (E)','SRA','4.50'],
  ['Pashmina Developers','Chandivali','SRA','7.70'],
  ['Runwal Group','Andheri (E)','Commercial','9.50'],
  ['Brookfield — City Park','Powai','Commercial','3.50'],
  ['Brookfield — Waterstone','Airport','Commercial','16.00'],
  ['Brookfield — Equinox Business Park','Kurla','Commercial','N/A'],
  ['The Phoenix Mills Limited','Lower Parel','Commercial','9.50'],
  ['Rockfort — Leela Hotel','Mumbai','Commercial','12.00'],
  ['Future Group — SOBO Central (Retrofitting)','Tardeo','Commercial','N/A'],
  ['Fairmont Hotel (Shrem)','Airport','Commercial','11.00'],
  ['Karmvir Hotel','Airport','Commercial','4.00'],
  ['Raptokos Brett & Co. Ltd.','Worli','Commercial','6.50'],
];

$tabs = [
  'all' => ['label' => 'All',         'rows' => $projects],
  'res' => ['label' => 'Residential', 'rows' => array_values(array_filter($projects, fn($p) => $p[2] === 'Residential'))],
  'sra' => ['label' => 'SRA',         'rows' => array_values(array_filter($projects, fn($p) => $p[2] === 'SRA'))],
  'com' => ['label' => 'Commercial',  'rows' => array_values(array_filter($projects, fn($p) => $p[2] === 'Commercial'))],
];
@endphp

@section('content')

<div class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="page-hero-photo" style="background-image:url('{{ asset('images/hero.jpg') }}')"></div>
  <div class="page-hero-grid"></div><div class="page-hero-accent"></div>
  <div class="container">
    <p class="page-hero-eyebrow reveal">Our Portfolio</p>
    <h1 class="page-hero-h1 reveal d1">45+ Clients.<br><em>500+</em> Projects.</h1>
    <p class="page-hero-desc reveal d2">From Shapoorji Pallonji to Phoenix Mills &mdash; Aakar has been the regulatory backbone for Mumbai&rsquo;s most significant real estate developments.</p>
  </div>
</div>

<!-- CLIENTS -->
<section id="clients" class="sect bg-2">
  <div class="container">
    <div class="flex-head" style="margin-bottom:56px">
      <div>
        <p class="section-label reveal">Our Clients</p>
        <h2 class="section-h2 reveal d1">India&rsquo;s <em>Leading</em> Developers</h2>
      </div>
      <p class="section-intro reveal d2" style="max-width:300px;text-align:right">Trusted by residential, SRA and commercial developers across Mumbai Metropolitan Region.</p>
    </div>
    <div class="logo-grid reveal">
      @foreach ($clientList as $name)
        <div class="logo-cell"><span class="logo-name">{{ $name }}</span></div>
      @endforeach
    </div>
  </div>
</section>

<!-- SELECTED WORK -->
<section class="sect-sm bg-1 bordered-top">
  <div class="container">
    <div class="flex-head" style="margin-bottom:8px">
      <div>
        <p class="section-label reveal">Selected Work</p>
        <h2 class="section-h2 reveal d1">Approvals We&rsquo;ve <em>Delivered</em></h2>
      </div>
    </div>
    @php
    $work = [
      ['img' => 'projects/p1.jpg', 'name' => 'Fairmont Hotel (Shrem)', 'meta' => 'Commercial · Airport · 11.00 L sq.ft'],
      ['img' => 'projects/p2.jpg', 'name' => 'Waterstones', 'meta' => 'Commercial · Brookfield · 16.00 L sq.ft'],
      ['img' => 'projects/p3.jpg', 'name' => 'Aurum Tower', 'meta' => 'Residential · MMR'],
      ['img' => 'projects/p4.jpg', 'name' => 'Residential High-Rise', 'meta' => 'Residential · Redevelopment'],
      ['img' => 'projects/p5.jpg', 'name' => 'Premium Tower', 'meta' => 'Residential · Suburban Mumbai'],
      ['img' => 'projects/p6.jpg', 'name' => 'Twin-Tower Development', 'meta' => 'Residential · Mixed-Use Podium'],
    ];
    @endphp
    <div class="work-grid reveal d1">
      @foreach ($work as $w)
        <figure class="work-item">
          <img src="{{ asset('images/'.$w['img']) }}" alt="{{ $w['name'] }}" loading="lazy">
          <figcaption class="work-cap"><b>{{ $w['name'] }}</b>{{ $w['meta'] }}</figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects" class="sect bg-2">
  <div class="container">
    <div class="flex-head" style="margin-bottom:48px">
      <div>
        <p class="section-label reveal">Project Portfolio</p>
        <h2 class="section-h2 reveal d1">Major <em>Projects</em></h2>
      </div>
      <p style="font-family:var(--ff-mono);font-size:12px;letter-spacing:.08em;color:var(--muted);text-align:right;max-width:280px" class="reveal d2">Area in lacs sq.ft. Projects span residential, SRA and commercial categories.</p>
    </div>

    <div class="proj-tabs reveal">
      @foreach ($tabs as $key => $tab)
        <button class="proj-tab @if($key === 'all') active @endif" onclick="aakarShowTab('{{ $key }}', this)">{{ $tab['label'] }}</button>
      @endforeach
    </div>

    @foreach ($tabs as $key => $tab)
      <div class="proj-content @if($key === 'all') active @endif" id="tab-{{ $key }}">
        <div class="proj-table-wrap">
          <table class="proj-table">
            <thead>
              <tr>
                <th>#</th><th>Client / Developer</th><th>Location</th>
                @if($key === 'all')<th>Category</th>@endif
                <th style="text-align:right">Area (Lacs sq.ft)</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($tab['rows'] as $i => $row)
                <tr>
                  <td class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                  <td>{{ $row[0] }}</td>
                  <td>{{ $row[1] }}</td>
                  @if($key === 'all')<td>{{ $row[2] }}</td>@endif
                  <td class="area">{{ $row[3] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endforeach
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <p class="section-label reveal" style="justify-content:center">Your Project Next</p>
    <h2 class="section-h2 reveal d1">Add Your Project to <em>Our Portfolio</em></h2>
    <div class="cta-btns reveal d2"><a href="{{ route('contact') }}" class="btn-primary">Start a Conversation</a><a href="{{ route('what-we-do') }}" class="btn-ghost">Our Services &rarr;</a></div>
  </div>
</section>

@endsection
