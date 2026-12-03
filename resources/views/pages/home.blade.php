@extends('layouts.app')
@section('title', 'Vividtable')
@section('meta_description', 'Vividtable in Addis Ababa: For real estate in Addis Ababa, Vividtable uses Review Manager Property instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Real estate</p>
<h1>Review Manager Property</h1>
<p>Vividtable in Addis Ababa: For real estate in Addis Ababa, Vividtable uses Review Manager Property instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividtable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividtable keeps</h2>
<p class="lede">These six books are the operating record for Review Manager Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Review Manager Property</h3><p>Property code, Address, Available, Property note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Review Manager Property</h3><p>Account, Contact, Credit ok, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividtable</h3><p>Currency, Approved, Money note, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Station, Skill, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Review Manager Property</h3><p>Supplier, Item, Supplier SKU, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividtable</h3><p>Entry, Happened, Time, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividtable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@review-manager-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@review-manager-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
