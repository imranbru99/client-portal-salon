@extends('layouts.app')
@section('title', 'Client Portal Salon')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Willowfield keeps Client Portal Salon on one screen so a salon and wellness team in Sao Paulo can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Salon</h3><p>Service, Stylist, Retail added, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Salon</h3><p>Account, Contact, Opened, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowfield</h3><p>Payer, Due, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Role title, Phone, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Salon</h3><p>Item, Last cost, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowfield</h3><p>Location, Witness, File reference, Cost impact</p></div></a></div>
</div></section>
@endsection
