<div class="empty">
  <div class="e-ico"><x-admin.icon :name="$icon ?? 'inbox'" size="lg" /></div>
  <h3>{{ $title }}</h3>
  <p>{{ $text ?? '' }}</p>
  @isset($action){!! $action !!}@endisset
</div>
