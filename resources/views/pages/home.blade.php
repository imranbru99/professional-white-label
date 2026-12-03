@extends('layouts.app')
@section('title', 'Keelgate')
@section('meta_description', 'Open Keelgate when the office in Singapore needs Professional White Label handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Professional services</p>
<h1>Professional White Label</h1>
<p>Open Keelgate when the office in Singapore needs Professional White Label handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keelgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keelgate keeps</h2>
<p class="lede">These six books are the operating record for Professional White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional White Label</h3><p>Matter, Opened, Hours, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional White Label</h3><p>Account, Contact, Reference, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keelgate</h3><p>Payer, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Role title, Shift, Hourly rate, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional White Label</h3><p>Item, Supplier SKU, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keelgate</h3><p>File reference, Cost impact, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keelgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
