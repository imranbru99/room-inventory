@extends('layouts.app')
@section('title', 'Room Inventory')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For hospitality in Auckland, Harbormill uses Room Inventory instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Room Inventory</h3><p>SKU, Bin, On hand, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Room Inventory</h3><p>Guest, Folio, Nights, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harbormill</h3><p>Money record, Issued, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Person, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Room Inventory</h3><p>Supplier, Pack quantity, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harbormill</h3><p>Entry, Owner, Closed, What happened</p></div></a></div>
</div></section>
@endsection
