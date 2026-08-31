<footer>
  <div class="container">
    <div class="footer-inner">
      <div>
        <a href="{{ route('home') }}" class="nav-logo footer-logo">
          <img src="{{ asset('images/logo.png') }}" alt="Aakar Architects &amp; Consultants" class="nav-logo-mark" width="78" height="52">
        </a>
        <p class="footer-brand-text">A single window consultant bridging developers and authorities across Mumbai Metropolitan Region since 2005.</p>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="{{ route('who-we-are') }}">Who Are We</a></li>
          <li><a href="{{ route('what-we-do') }}">What We Do</a></li>
          <li><a href="{{ route('expertise') }}">Expertise</a></li>
          <li><a href="{{ route('at-aakar') }}">At Aakar</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>At Aakar</h4>
        <ul>
          <li><a href="{{ route('at-aakar') }}#founder">Founder</a></li>
          <li><a href="{{ route('at-aakar') }}#partners">Partners</a></li>
          <li><a href="{{ route('at-aakar') }}#team">Our Team</a></li>
          <li><a href="{{ route('clients-projects') }}#clients">Clients</a></li>
          <li><a href="{{ route('clients-projects') }}#projects">Projects</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="tel:02226129933">022 26129933 / 44 / 55 / 66</a></li>
          <li><a href="mailto:admin@aakararchitect.org">admin@aakararchitect.org</a></li>
          <li><a href="{{ route('contact') }}">Get in Touch &rarr;</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span class="footer-copy">&copy; {{ date('Y') }} Aakar Architects &amp; Consultants Pvt. Ltd &middot; Vile Parle East, Mumbai &middot; Est. 2005</span>
      <div class="footer-social">
        <a href="https://www.facebook.com/aakar2007" target="_blank" rel="noopener">Facebook</a>
        <a href="https://www.linkedin.com/in/aakar-architects-consultants-90b67520/" target="_blank" rel="noopener">LinkedIn</a>
      </div>
    </div>
  </div>
</footer>
