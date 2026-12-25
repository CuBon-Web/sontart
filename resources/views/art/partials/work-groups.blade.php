@foreach ($workGroups as $group)
@if (!empty($group['works']))
<section class="ad-section">
  <h2>{{ $group['title'] }}</h2>
  @include('art.partials.works', ['works' => $group['works']])
</section>
@endif
@endforeach
