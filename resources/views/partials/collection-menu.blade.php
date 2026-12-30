{{-- Header mega menu. Expects $navMenu from App\Support\CollectionMenu. --}}
@php($menuItems = [...$navMenu['categories'], ...$navMenu['sports']])
<div class="mega" data-mega>
  <div class="mega-in">
    <div class="mega-nav">
      <ul class="mega-list mega-l1">
        @foreach ($menuItems as $item)
          @php($hasMenu = $item['children'] !== [])
          @if ($loop->first && $navMenu['categories'] !== [])<li class="mega-head" aria-hidden="true">Categories</li>@endif
          @if ($loop->index === count($navMenu['categories']) && $navMenu['sports'] !== [])<li class="mega-head" aria-hidden="true">Sports</li>@endif
          <li class="{{ $hasMenu ? 'has' : '' }} {{ $loop->first ? 'on' : '' }}">
            <a href="{{ $item['url'] }}" @if (url()->current() === $item['url']) aria-current="page" @endif><svg class="mi" aria-hidden="true"><use href="#mi-{{ $item['icon'] }}"/></svg><span>{{ $item['label'] }}</span>@if ($hasMenu)<i aria-hidden="true"></i>@endif</a>
            @if ($hasMenu)
              <div class="mega-panel">
                <ul class="mega-list">
                  @foreach ($item['children'] as $child)
                    @php($hasProducts = $child['children'] !== [])
                    <li class="{{ $hasProducts ? 'has' : '' }} {{ $loop->first ? 'on' : '' }}">
                      <a href="{{ $child['url'] }}"><span>{{ $child['label'] }}</span>@if ($hasProducts)<i aria-hidden="true"></i>@endif</a>
                      @if ($hasProducts)
                        <div class="mega-panel">
                          <ul class="mega-list">
                            @foreach ($child['children'] as $product)
                              <li><a href="{{ $product['url'] }}"><span>{{ $product['label'] }}</span></a></li>
                            @endforeach
                            <li class="mega-all"><a href="{{ $child['url'] }}">View all {{ $child['label'] }}</a></li>
                          </ul>
                        </div>
                      @endif
                    </li>
                  @endforeach
                  <li class="mega-all"><a href="{{ $item['url'] }}">View all {{ $item['label'] }}</a></li>
                </ul>
              </div>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
    <aside class="mega-card">
      @if (config('wellsports.kit_builder.enabled', true))
        <a class="mega-kit" href="{{ route('kit-builder') }}">{{ config('wellsports.kit_builder.nav_label') ?: 'Design Your Kit' }}</a>
      @endif
      <strong class="mega-why">Why {{ config('wellsports.brand.name') }}</strong>
      <ul>
        @if ($navMenu['min_order'])<li><svg viewBox="0 0 16 16" aria-hidden="true"><use href="#tick"/></svg>Orders from {{ $navMenu['min_order'] }} {{ Str::plural('piece', $navMenu['min_order']) }}</li>@endif
        @foreach (config('wellsports.trust_items', []) as $trust)
          <li><svg viewBox="0 0 16 16" aria-hidden="true"><use href="#tick"/></svg>{{ $trust['label'] }}</li>
        @endforeach
      </ul>
      <a class="mega-cat" href="{{ route('products.index') }}#catalogue-categories">All categories <span aria-hidden="true">→</span></a>
    </aside>
  </div>
</div>
