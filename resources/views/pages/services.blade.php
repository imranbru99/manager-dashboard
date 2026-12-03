@extends('layouts.app')
@section('title', 'Manager Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Manager Dashboard is the operating desk Metrowest uses in Karachi for local business work: customers, stock, money, and the people on the desk.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manager Dashboard</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manager Dashboard</h3><p>Account, Phone, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metrowest</h3><p>Money record, Payer, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manager Dashboard</h3><p>Supplier, Item, Supplier contact, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metrowest</h3><p>Entry, Time, Owner, Follow up</p></div></a></div>
</div></section>
@endsection
