@extends('layouts.app')
@section('title', 'Willowbarn')
@section('meta_description', 'Willowbarn\'s Weekly Wholesale Review is the wholesale record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Wholesale</p>
<h1>Weekly Wholesale Review</h1>
<p>Willowbarn\'s Weekly Wholesale Review is the wholesale record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowbarn keeps</h2>
<p class="lede">These six books are the operating record for Weekly Wholesale Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Wholesale Review</h3><p>Order number, Account, Priority, Approved</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Wholesale Review</h3><p>Account, Contact, Channel, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowbarn</h3><p>Currency, Approved, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Language, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Wholesale Review</h3><p>Supplier SKU, Next delivery, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowbarn</h3><p>Witness, Minutes, Cost impact, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-wholesale-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-wholesale-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
