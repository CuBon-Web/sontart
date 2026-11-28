@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title', 'Học ' . languageName($course->name))
@section('css')
<link href="/frontend/css/course.css" rel="stylesheet">
@endsection
@section('content')
<script type="application/json" id="course-player-data">{!! json_encode($player, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
<div id="course-player"></div>
@endsection
@section('js')
<script src="https://embed.cloudflarestream.com/embed/sdk.latest.js"></script>
<script src="/js/course-player.js"></script>
@endsection
