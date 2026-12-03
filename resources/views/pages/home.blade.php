@extends('layouts.app')
@section('title', 'Brightbarn')
@section('meta_description', 'Approval Auto at Brightbarn is how a Amsterdam garage opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Automotive</p>
<h1>Approval Auto</h1>
<p>Approval Auto at Brightbarn is how a Amsterdam garage opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightbarn keeps</h2>
<p class="lede">These six books are the operating record for Approval Auto. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Approval Auto</h3><p>Job card, Plate, Due, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Approval Auto</h3><p>Account, Contact, Due, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightbarn</h3><p>Currency, Issued, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Badge, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Approval Auto</h3><p>Supplier SKU, Pack quantity, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightbarn</h3><p>Owner, Witness, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@approval-auto.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@approval-auto.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
