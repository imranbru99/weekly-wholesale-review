@extends('layouts.app')
@section('title', 'Weekly Wholesale Review')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Willowbarn\'s Weekly Wholesale Review is the wholesale record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Wholesale Review</h3><p>Order number, Account, Priority, Approved</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Wholesale Review</h3><p>Account, Contact, Channel, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowbarn</h3><p>Currency, Approved, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Language, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Wholesale Review</h3><p>Supplier SKU, Next delivery, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowbarn</h3><p>Witness, Minutes, Cost impact, Extra note</p></div></a></div>
</div></section>
@endsection
