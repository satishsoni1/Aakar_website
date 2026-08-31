{{-- Rolling client-logo bar. Logos sit on light chips so the (mostly dark)
     wordmarks stay legible on the dark theme. Auto-scrolls, pauses on hover.
     Source list: config/clients.php --}}
@php($logos = $logos ?? config('clients.logos', []))
<section class="client-bar" aria-label="Selected clients">
  <p class="client-bar-label">Trusted by Mumbai&rsquo;s leading developers</p>
  <div class="client-track">
    @foreach ($logos as $c)
      <div class="client-logo">
        <img src="{{ asset('images/clients/'.$c['file']) }}" alt="{{ $c['name'] }}" loading="lazy" width="150" height="60">
      </div>
    @endforeach
    {{-- duplicate set for a seamless -50% loop --}}
    @foreach ($logos as $c)
      <div class="client-logo" aria-hidden="true">
        <img src="{{ asset('images/clients/'.$c['file']) }}" alt="" loading="lazy" width="150" height="60">
      </div>
    @endforeach
  </div>
</section>
