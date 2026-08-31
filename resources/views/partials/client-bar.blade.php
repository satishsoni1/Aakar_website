{{--
  Rolling client-logo bar. Text wordmarks for now — auto-scrolls, pauses on hover.
  To use real images later: put files in public/images/clients/<slug>.svg and
  swap the <span> below for:
      <img src="{{ asset('images/clients/'.\Illuminate\Support\Str::slug($client).'.svg') }}" alt="{{ $client }}">
--}}
@php($clients = $clients ?? \App\Http\Controllers\PageController::CLIENTS)
<section class="client-bar" aria-label="Selected clients">
  <p class="client-bar-label">Trusted by Mumbai&rsquo;s leading developers</p>
  <div class="client-track">
    @foreach ($clients as $client)
      <div class="client-logo"><span>{{ $client }}</span></div>
    @endforeach
    {{-- duplicate set for a seamless -50% loop --}}
    @foreach ($clients as $client)
      <div class="client-logo" aria-hidden="true"><span>{{ $client }}</span></div>
    @endforeach
  </div>
</section>
