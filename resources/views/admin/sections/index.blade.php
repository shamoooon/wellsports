@extends('admin.layouts.app')
@section('title', 'Homepage sections')

@section('content')
<div class="page-head">
  <div><h1>Homepage sections</h1><p>Edit the text, lists and photos of every homepage section. Changes go live as soon as you save.</p></div>
  <div class="actions"><a class="btn btn-secondary" href="{{ route('home') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View homepage</a></div>
</div>
<div class="grid g-3">
  <a class="tile-link" href="{{ route('admin.banners.index') }}"><span class="s-ico ico-brand"><x-admin.icon name="flag" /></span><div><h3>Hero banners</h3><p>Rotating slides at the top of the page.</p></div></a>
  @foreach ($sections as $key => $section)
    <a class="tile-link" href="{{ route('admin.sections.edit', $key) }}"><span class="s-ico ico-gray"><x-admin.icon :name="$section['icon']" /></span><div><h3>{{ $section['title'] }}</h3><p>{{ $section['description'] }}</p></div></a>
  @endforeach
  <a class="tile-link" href="{{ route('admin.sports.index') }}"><span class="s-ico ico-violet"><x-admin.icon name="trophy" /></span><div><h3>Sport tiles</h3><p>Managed in Catalogue → Sports.</p></div></a>
  <a class="tile-link" href="{{ route('admin.categories.index') }}"><span class="s-ico ico-violet"><x-admin.icon name="folder" /></span><div><h3>Product category cards</h3><p>Managed in Catalogue → Categories.</p></div></a>
</div>
@endsection
