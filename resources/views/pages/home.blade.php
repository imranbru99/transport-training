@extends('layouts.app')
@section('title', 'Vividline')
@section('meta_description', 'In Taipei, Vividline runs Transport Training as the daily book of the fleet, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Transport</p>
<h1>Transport Training</h1>
<p>In Taipei, Vividline runs Transport Training as the daily book of the fleet, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividline keeps</h2>
<p class="lede">These six books are the operating record for Transport Training. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport Training</h3><p>Unit, Plate, Delivered, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport Training</h3><p>Account, Contact, Credit ok, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividline</h3><p>Money record, Payer, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Person, Role title, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport Training</h3><p>Supplier, Item, Supplier contact, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividline</h3><p>Entry, Time, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@transport-training.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@transport-training.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
