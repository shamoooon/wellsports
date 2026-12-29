<div class="factory-grid rv">
  @foreach ([
    'cutting-table' => 'Fabric being laid out on the cutting table',
    'sublimation-printing' => 'Sublimation printer printing team shirts',
    'embroidery' => 'Multi-head embroidery machine',
    'stitching' => 'Machinist stitching a garment',
    'pressing' => 'Finishing and pressing garments',
    'building-day' => 'Our factory building',
    'building-night' => 'Our factory building at night',
  ] as $photo => $alt)
    <img src="{{ asset('images/factory/'.$photo.'.jpg') }}" alt="{{ $alt }}" width="1200" height="1200" loading="lazy" decoding="async">
  @endforeach
</div>
