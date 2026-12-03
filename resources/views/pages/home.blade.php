@extends('layouts.app')
@section('title', 'Willowfield')
@section('meta_description', 'Willowfield keeps Client Portal Salon on one screen so a salon and wellness team in Sao Paulo can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Salon and wellness</p>
<h1>Client Portal Salon</h1>
<p>Willowfield keeps Client Portal Salon on one screen so a salon and wellness team in Sao Paulo can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowfield keeps</h2>
<p class="lede">These six books are the operating record for Client Portal Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Salon</h3><p>Service, Stylist, Retail added, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Salon</h3><p>Account, Contact, Opened, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowfield</h3><p>Payer, Due, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Role title, Phone, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Salon</h3><p>Item, Last cost, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowfield</h3><p>Location, Witness, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-portal-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-portal-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
