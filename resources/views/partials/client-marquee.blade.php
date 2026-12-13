@php
  $logos = $clientLogos ?? null;
  if (!$logos || $logos->isEmpty()) {
      $logos = rescue(function () {
          $cached = cache()->get('active_client_logos');
          if ($cached && $cached->isNotEmpty()) {
              return $cached;
          }
          $fresh = \App\Models\ClientLogo::active()->get();
          if ($fresh->isNotEmpty()) {
              cache()->put('active_client_logos', $fresh, 3600);
          }
          return $fresh;
      }, collect());
  }
  if (!$logos || $logos->isEmpty()) {
      $logos = collect([
          (object) ['name' => 'Aarohi Classic Championship', 'logo_path' => 'images/clients/aarohi-logo.webp', 'website_url' => null],
          (object) ['name' => 'Aarya Waste Innovations', 'logo_path' => 'images/clients/aarya-logo.webp', 'website_url' => null],
          (object) ['name' => 'Austin Moto Premium', 'logo_path' => 'images/clients/austin-logo.webp', 'website_url' => null],
          (object) ['name' => 'Diets by Dietitian', 'logo_path' => 'images/clients/diets-logo.webp', 'website_url' => null],
          (object) ['name' => 'Dreamland Vacations', 'logo_path' => 'images/clients/dream-logo.webp', 'website_url' => null],
          (object) ['name' => 'OMG Rental Bikes', 'logo_path' => 'images/clients/omg-logo.webp', 'website_url' => null],
          (object) ['name' => 'Rednetik', 'logo_path' => 'images/clients/rednetik-logo.webp', 'website_url' => null],
          (object) ['name' => 'Shinne Interior', 'logo_path' => 'images/clients/shine-interior-logo.png', 'website_url' => null],
          (object) ['name' => 'Shristiyam', 'logo_path' => 'images/clients/shristiyam_logo.webp', 'website_url' => null],
          (object) ['name' => 'Trevanta International', 'logo_path' => 'images/clients/trevanta_logo.webp', 'website_url' => null],
      ]);
  }
  $headingText = $heading ?? ($marqueeHeading ?? 'Trusted by modern brands, ambitious startups, and fast-growing businesses worldwide');
@endphp

@if($logos && $logos->count() > 0)
<section class="marquee-section">
  @if(!empty($headingText))
    <div class="container">
      <h2 class="marquee-heading" data-viewport="true">{{ $headingText }}</h2>
    </div>
  @endif
  <div class="marquee-container">
    <div class="marquee-track">
      @foreach($logos as $client)
        <div class="marquee-item">
          @if($client->website_url)
            <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer">
              <img src="{{ asset($client->logo_path) }}" alt="{{ $client->name }}" loading="lazy">
            </a>
          @else
            <img src="{{ asset($client->logo_path) }}" alt="{{ $client->name }}" loading="lazy">
          @endif
        </div>
      @endforeach

      <!-- Loop duplicates for continuous smooth marquee scroller -->
      @foreach($logos as $client)
        <div class="marquee-item" aria-hidden="true">
          @if($client->website_url)
            <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer" tabindex="-1">
              <img src="{{ asset($client->logo_path) }}" alt="{{ $client->name }}" loading="lazy">
            </a>
          @else
            <img src="{{ asset($client->logo_path) }}" alt="{{ $client->name }}" loading="lazy">
          @endif
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

