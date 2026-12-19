{{-- <option> list of categories with subcategories indented. Expects: $categories (Category::tree()), $selected --}}
@foreach ($categories as $c)
  <option value="{{ $c->id }}" @selected($selected == $c->id)>{{ $c->name }}{{ $c->is_active ? '' : ' (hidden)' }}</option>
  @foreach ($c->children as $sub)
    <option value="{{ $sub->id }}" @selected($selected == $sub->id)>&nbsp;&nbsp;&nbsp;↳ {{ $sub->name }}{{ $sub->is_active && $c->is_active ? '' : ' (hidden)' }}</option>
  @endforeach
@endforeach
