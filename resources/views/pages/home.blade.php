@extends('layouts.app')
@section('title', 'Metrowest')
@section('meta_description', 'Manager Dashboard is the operating desk Metrowest uses in Karachi for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Local business</p>
<h1>Manager Dashboard</h1>
<p>Manager Dashboard is the operating desk Metrowest uses in Karachi for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metrowest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metrowest keeps</h2>
<p class="lede">These six books are the operating record for Manager Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manager Dashboard</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manager Dashboard</h3><p>Account, Phone, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metrowest</h3><p>Money record, Payer, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manager Dashboard</h3><p>Supplier, Item, Supplier contact, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metrowest</h3><p>Entry, Time, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metrowest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manager-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manager-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
