@extends('layouts.app')

@section('title', 'Contact | Aakar Architects & Consultants')

@section('content')

<div class="page-hero" style="padding:170px 0 80px">
  <div class="page-hero-bg"></div>
  <div class="page-hero-photo" style="background-image:url('{{ asset('images/projects/p1.jpg') }}')"></div>
  <div class="page-hero-grid"></div><div class="page-hero-accent"></div>
  <div class="container">
    <p class="page-hero-eyebrow reveal">Get in Touch</p>
    <h1 class="page-hero-h1 reveal d1">Let&rsquo;s <em>Begin</em><br>Your Project.</h1>
    <p class="page-hero-desc reveal d2">Reach out to Aakar and let our team navigate the regulatory landscape for you &mdash; from first consultation to final clearance.</p>
  </div>
</div>

<section class="sect bg-2">
  <div class="container">
    <div class="split-3-2">
      <div>
        <p class="section-label reveal">Our Office</p>
        <h2 class="section-h2 reveal d1" style="font-size:clamp(28px,3vw,44px);margin-bottom:40px">Vile Parle <em>East</em>, Mumbai</h2>
        <div class="detail-item reveal d2">
          <span class="detail-key">Address</span>
          <span class="detail-val">Gr. Floor, Satyanarayan Prasad Commercial Center,<br>Dayaldas Road, Vile Parle (East),<br>Mumbai 400057</span>
        </div>
        <div class="detail-item reveal d3">
          <span class="detail-key">Phone</span>
          <span class="detail-val">
            <a href="tel:02226129933">022 26129933</a><br>
            <a href="tel:02226129944">022 26129944</a><br>
            <a href="tel:02226129955">022 26129955</a><br>
            <a href="tel:02226129966">022 26129966</a>
          </span>
        </div>
        <div class="detail-item reveal d3">
          <span class="detail-key">Email</span>
          <span class="detail-val"><a href="mailto:admin@aakararchitect.org">admin@aakararchitect.org</a></span>
        </div>
        <div class="detail-item reveal d4">
          <span class="detail-key">Hours</span>
          <span class="detail-val">Monday &ndash; Saturday<br>10:00 AM &ndash; 6:30 PM</span>
        </div>
        <div class="detail-item reveal d4">
          <span class="detail-key">Social</span>
          <span class="detail-val">
            <a href="https://www.facebook.com/aakar2007" target="_blank" rel="noopener">Facebook &rarr;</a><br>
            <a href="https://www.linkedin.com/in/aakar-architects-consultants-90b67520/" target="_blank" rel="noopener">LinkedIn &rarr;</a>
          </span>
        </div>
        <div class="map-wrap reveal d5">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.26314769797!2d72.84921131437707!3d19.096108356303674!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c9b2ae55ab89%3A0x8e14c8c3f0608b4!2sAakar%20Architects%20%26%20Consultants%20Pvt.%20Ltd!5e0!3m2!1sen!2sin!4v1596259209173!5m2!1sen!2sin" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Aakar office location"></iframe>
        </div>
      </div>

      <div id="contact-form">
        <p class="section-label reveal">Send a Message</p>
        <h2 class="section-h2 reveal d1" style="font-size:clamp(28px,3vw,44px);margin-bottom:36px">Tell Us About Your <em>Project</em></h2>

        @if (session('status'))
          <p class="form-note" role="status" style="margin-bottom:24px">{{ session('status') }}</p>
        @endif

        <form action="{{ route('contact.submit') }}" method="POST">
          @csrf
          {{-- anti-spam honeypot: hidden from people, tempting to bots --}}
          <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          </div>
          <div class="form-row-2 reveal d2">
            <div class="form-group">
              <label class="form-label" for="fname">First Name</label>
              <input class="form-input" id="fname" type="text" name="fname" value="{{ old('fname') }}" placeholder="First name" required>
              @error('fname')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
              <label class="form-label" for="lname">Last Name</label>
              <input class="form-input" id="lname" type="text" name="lname" value="{{ old('lname') }}" placeholder="Last name" required>
              @error('lname')<span class="form-error">{{ $message }}</span>@enderror
            </div>
          </div>
          <div class="form-row-2 reveal d2">
            <div class="form-group">
              <label class="form-label" for="email">Email Address</label>
              <input class="form-input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required>
              @error('email')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
              <label class="form-label" for="phone">Phone Number</label>
              <input class="form-input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 98xxx xxxxx">
              @error('phone')<span class="form-error">{{ $message }}</span>@enderror
            </div>
          </div>
          <div class="form-group reveal d3">
            <label class="form-label" for="company">Company / Developer Name</label>
            <input class="form-input" id="company" type="text" name="company" value="{{ old('company') }}" placeholder="Your company or development firm">
          </div>
          <div class="form-group reveal d3">
            <label class="form-label" for="project_type">Project Type</label>
            <select class="form-select" id="project_type" name="project_type">
              <option value="" disabled @selected(!old('project_type'))>Select a project type</option>
              @foreach (['Residential Development','SRA / Redevelopment Project','Commercial / Hotel','Mixed-Use Development','Industrial / Warehouse','Other'] as $opt)
                <option @selected(old('project_type') === $opt)>{{ $opt }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group reveal d3">
            <label class="form-label" for="service">Service Required</label>
            <select class="form-select" id="service" name="service">
              <option value="" disabled @selected(!old('service'))>What do you need help with?</option>
              @foreach (['Building Plan Approval','Occupation Certificate (OC)','SRA / Slum Rehabilitation Approval','Government NOCs (Fire, Airport, Environment, etc.)','Land NOCs & Layout Approvals','Revenue Documents (7/12, Jamabandi, etc.)','Operational Clearances','General Consultation / Due Diligence','Multiple Services'] as $opt)
                <option @selected(old('service') === $opt)>{{ $opt }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group reveal d4">
            <label class="form-label" for="location">Project Location</label>
            <input class="form-input" id="location" type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Andheri East, Chembur, Kandivali…">
          </div>
          <div class="form-group reveal d4">
            <label class="form-label" for="message">Message / Project Brief</label>
            <textarea class="form-textarea" id="message" name="message" placeholder="Briefly describe your project — scale, current stage, key approvals needed…">{{ old('message') }}</textarea>
          </div>
          <div class="reveal d5"><button type="submit" class="form-submit">Send Message &rarr;</button></div>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="sect-sm bg-1 bordered-top">
  <div class="container">
    <p class="section-label reveal">What Happens Next</p>
    <h2 class="section-h2 reveal d1" style="margin-bottom:56px">Our <em>Engagement</em> Process</h2>
    <div class="pillar-grid" style="grid-template-columns:repeat(4,1fr)">
      <div class="pillar reveal"><span class="pillar-num">Step 1</span><div class="pillar-title">Initial Call</div><p class="pillar-desc">We schedule a consultation to understand your project &mdash; location, scale, stage and key approvals needed.</p></div>
      <div class="pillar reveal d1"><span class="pillar-num">Step 2</span><div class="pillar-title">Scope &amp; Timeline</div><p class="pillar-desc">We map every regulatory requirement and provide a clear timeline and fee structure tailored to your project.</p></div>
      <div class="pillar reveal d2"><span class="pillar-num">Step 3</span><div class="pillar-title">Engagement</div><p class="pillar-desc">We assign the right specialist from our 45-member team and begin the approval process with full transparency.</p></div>
      <div class="pillar reveal d3"><span class="pillar-num">Step 4</span><div class="pillar-title">Delivery</div><p class="pillar-desc">From first NOC to Occupancy Certificate &mdash; we see it through. You build; we handle the complexity.</p></div>
    </div>
  </div>
</section>

@endsection
