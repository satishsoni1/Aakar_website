<nav>
  <a href="{{ route('home') }}" class="nav-logo" aria-label="Aakar Architects &amp; Consultants — home">
    <img src="{{ asset('images/logo.png') }}" alt="Aakar Architects &amp; Consultants" class="nav-logo-mark" width="69" height="46">
  </a>

  <button class="nav-toggle" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="primary-nav">
    <span></span><span></span><span></span>
  </button>

  <ul class="nav-links" id="primary-nav">
    <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a></li>
    <li><a href="{{ route('who-we-are') }}" @class(['active' => request()->routeIs('who-we-are')])>Who Are We</a></li>
    <li><a href="{{ route('what-we-do') }}" @class(['active' => request()->routeIs('what-we-do')])>What We Do</a></li>
    <li><a href="{{ route('expertise') }}" @class(['active' => request()->routeIs('expertise')])>Expertise</a></li>
    <li class="has-drop">
      <a href="{{ route('at-aakar') }}" @class(['active' => request()->routeIs('at-aakar')])>At Aakar <span class="chevron">&#9660;</span></a>
      <div class="dropdown">
        <a href="{{ route('at-aakar') }}#founder">Founder</a>
        <a href="{{ route('at-aakar') }}#partners">Partners</a>
        <a href="{{ route('at-aakar') }}#team">Our Team</a>
      </div>
    </li>
    <li class="has-drop">
      <a href="{{ route('clients-projects') }}" @class(['active' => request()->routeIs('clients-projects')])>Clients &amp; Projects <span class="chevron">&#9660;</span></a>
      <div class="dropdown">
        <a href="{{ route('clients-projects') }}#clients">Clients</a>
        <a href="{{ route('clients-projects') }}#projects">Projects</a>
      </div>
    </li>
  </ul>

  <a href="{{ route('contact') }}" class="nav-cta"
     @if(request()->routeIs('contact')) style="background:var(--gold);color:var(--ink)" @endif>Contact Us</a>
</nav>
