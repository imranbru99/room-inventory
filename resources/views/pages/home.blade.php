@extends('layouts.app')
@section('title', 'Harbormill')
@section('meta_description', 'For hospitality in Auckland, Harbormill uses Room Inventory instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Hospitality</p>
<h1>Room Inventory</h1>
<p>For hospitality in Auckland, Harbormill uses Room Inventory instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harbormill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harbormill keeps</h2>
<p class="lede">These six books are the operating record for Room Inventory. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Room Inventory</h3><p>SKU, Bin, On hand, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Room Inventory</h3><p>Guest, Folio, Nights, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harbormill</h3><p>Money record, Issued, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Person, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Room Inventory</h3><p>Supplier, Pack quantity, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harbormill</h3><p>Entry, Owner, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harbormill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@room-inventory.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@room-inventory.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
